<?php

declare(strict_types=1);

namespace app\services\inventory;

use app\enums\DocumentStatus;
use app\models\inventory\ProductionConsumption;
use app\models\inventory\ProductionOrder;
use app\models\inventory\Recipe;
use app\models\inventory\RecipeItem;
use Yii;

/**
 * Проведение отгрузки: списание материалов по рецепту.
 */
final class ProductionOrderPostingService extends TransactionalService
{
    private readonly StockLedger $ledger;

    public function __construct(?StockLedger $ledger = null)
    {
        $this->ledger = $ledger ?? StockLedger::make();
    }

    /**
     * @throws InventoryException
     */
    public function post(int $orderId): void
    {
        $this->transaction(function () use ($orderId): void {
            $order = ProductionOrder::findOne($orderId);
            if ($order === null) {
                throw new InventoryException('Документ отгрузки не найден.');
            }

            $status = DocumentStatus::from($order->status);
            if (!$status->canPost()) {
                throw new InventoryException('Провести можно только заказ в статусе draft.');
            }

            Yii::$app->db->createCommand(
                'SELECT id FROM {{%production_orders}} WHERE id = :id FOR UPDATE',
                [':id' => $orderId],
            )->queryScalar();

            if ($order->getConsumptions()->exists()) {
                throw new InventoryException('Строки списания уже существуют.');
            }

            $recipe = Recipe::findOne((int) $order->recipe_id);
            if ($recipe === null) {
                throw new InventoryException('Рецепт не найден.');
            }

            /** @var RecipeItem[] $recipeItems */
            $recipeItems = $recipe->getItems()->all();
            if ($recipeItems === []) {
                throw new InventoryException('В рецепте нет состава.');
            }

            $outputQty = (string) $recipe->output_quantity;
            $scale = InventoryScale::scale();
            if (bccomp($outputQty, '0', $scale) !== 1) {
                throw new InventoryException('Некорректный output_quantity рецепта.');
            }

            $actualQty = (string) $order->actual_quantity;
            $consumptionRows = [];

            foreach ($recipeItems as $ri) {
                $consumeKg = bcmul(
                    (string) $ri->quantity,
                    bcdiv($actualQty, $outputQty, $scale),
                    $scale,
                );
                if (bccomp($consumeKg, '0', $scale) !== 1) {
                    continue;
                }

                $consumptionRows[] = [
                    'production_order_id' => $orderId,
                    'material_id' => (int) $ri->material_id,
                    'recipe_item_id' => (int) $ri->id,
                    'quantity' => $consumeKg,
                    'unit_id' => (int) $ri->unit_id,
                ];
            }

            if ($consumptionRows === []) {
                throw new InventoryException('Расчёт списания не дал строк.');
            }

            usort(
                $consumptionRows,
                static fn (array $a, array $b): int => $a['material_id'] <=> $b['material_id'],
            );

            $aggregate = [];
            foreach ($consumptionRows as $row) {
                $materialId = $row['material_id'];
                if (!isset($aggregate[$materialId])) {
                    $aggregate[$materialId] = InventoryScale::zeroQuantity();
                }
                $aggregate[$materialId] = bcadd($aggregate[$materialId], $row['quantity'], $scale);
            }

            foreach ($aggregate as $materialId => $totalConsume) {
                $current = $this->ledger->lockAndGetQuantity((int) $materialId);
                $this->ledger->assertSufficient($current, $totalConsume);
            }

            foreach ($consumptionRows as $row) {
                $consumption = new ProductionConsumption($row);
                if (!$consumption->save(false)) {
                    throw new InventoryException('Не удалось сохранить строку списания.');
                }
                $this->ledger->applyDelta(
                    $row['material_id'],
                    bcmul($row['quantity'], '-1', $scale),
                );
            }

            $order->status = DocumentStatus::Posted->value;
            $order->posted_at = date('Y-m-d H:i:s.u');
            if (!$order->save(false, ['status', 'posted_at'])) {
                throw new InventoryException('Не удалось обновить статус отгрузки.');
            }
        });
    }
}
