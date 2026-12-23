<?php

declare(strict_types=1);

use app\enums\DocumentStatus;
use app\services\inventory\ProductionOrderPostingService;
use app\services\inventory\StockLedger;
use yii\db\Migration;
use yii\db\Query;

/**
 * Тестовые отгрузки по рецептам M200, M300, M350 за август–сентябрь 2026
 * с проведением и списанием материалов со складов.
 */
class m261223_160000_seed_production_orders_aug_sep_2026 extends Migration
{
    private const ORDER_PREFIX = 'OTGR-26-';

    /**
     * @return list<array{
     *     number: string,
     *     date: string,
     *     customer_inn: string,
     *     recipe_code: string,
     *     planned: string,
     *     actual: string,
     *     price: string
     * }>
     */
    private function orders(): array
    {
        return [
            ['number' => self::ORDER_PREFIX . '0801', 'date' => '2026-08-06', 'customer_inn' => '7721453001', 'recipe_code' => 'M200', 'planned' => '8.00', 'actual' => '8.00', 'price' => '5200.00'],
            ['number' => self::ORDER_PREFIX . '0802', 'date' => '2026-08-09', 'customer_inn' => '7708453002', 'recipe_code' => 'M300', 'planned' => '6.00', 'actual' => '6.00', 'price' => '6100.00'],
            ['number' => self::ORDER_PREFIX . '0803', 'date' => '2026-08-12', 'customer_inn' => '5024453003', 'recipe_code' => 'M350', 'planned' => '5.00', 'actual' => '5.00', 'price' => '6800.00'],
            ['number' => self::ORDER_PREFIX . '0804', 'date' => '2026-08-15', 'customer_inn' => '5032453004', 'recipe_code' => 'M200', 'planned' => '7.00', 'actual' => '7.00', 'price' => '5200.00'],
            ['number' => self::ORDER_PREFIX . '0805', 'date' => '2026-08-18', 'customer_inn' => '7810453005', 'recipe_code' => 'M300', 'planned' => '8.00', 'actual' => '7.50', 'price' => '6100.00'],
            ['number' => self::ORDER_PREFIX . '0806', 'date' => '2026-08-20', 'customer_inn' => '504712345678', 'recipe_code' => 'M200', 'planned' => '6.00', 'actual' => '6.00', 'price' => '5200.00'],
            ['number' => self::ORDER_PREFIX . '0807', 'date' => '2026-08-23', 'customer_inn' => '7721453001', 'recipe_code' => 'M350', 'planned' => '7.00', 'actual' => '7.00', 'price' => '6800.00'],
            ['number' => self::ORDER_PREFIX . '0808', 'date' => '2026-08-26', 'customer_inn' => '7708453002', 'recipe_code' => 'M300', 'planned' => '6.50', 'actual' => '6.50', 'price' => '6100.00'],
            ['number' => self::ORDER_PREFIX . '0809', 'date' => '2026-08-29', 'customer_inn' => '5024453003', 'recipe_code' => 'M350', 'planned' => '6.00', 'actual' => '6.00', 'price' => '6800.00'],

            ['number' => self::ORDER_PREFIX . '0901', 'date' => '2026-09-03', 'customer_inn' => '5032453004', 'recipe_code' => 'M200', 'planned' => '8.00', 'actual' => '8.00', 'price' => '5300.00'],
            ['number' => self::ORDER_PREFIX . '0902', 'date' => '2026-09-06', 'customer_inn' => '7810453005', 'recipe_code' => 'M300', 'planned' => '7.00', 'actual' => '7.00', 'price' => '6200.00'],
            ['number' => self::ORDER_PREFIX . '0903', 'date' => '2026-09-10', 'customer_inn' => '504712345678', 'recipe_code' => 'M200', 'planned' => '6.00', 'actual' => '6.00', 'price' => '5300.00'],
            ['number' => self::ORDER_PREFIX . '0904', 'date' => '2026-09-13', 'customer_inn' => '7721453001', 'recipe_code' => 'M350', 'planned' => '6.00', 'actual' => '6.00', 'price' => '6900.00'],
            ['number' => self::ORDER_PREFIX . '0905', 'date' => '2026-09-17', 'customer_inn' => '7708453002', 'recipe_code' => 'M300', 'planned' => '7.00', 'actual' => '7.00', 'price' => '6200.00'],
            ['number' => self::ORDER_PREFIX . '0906', 'date' => '2026-09-20', 'customer_inn' => '5024453003', 'recipe_code' => 'M200', 'planned' => '7.00', 'actual' => '7.00', 'price' => '5300.00'],
            ['number' => self::ORDER_PREFIX . '0907', 'date' => '2026-09-23', 'customer_inn' => '5032453004', 'recipe_code' => 'M350', 'planned' => '6.00', 'actual' => '6.00', 'price' => '6900.00'],
            ['number' => self::ORDER_PREFIX . '0908', 'date' => '2026-09-26', 'customer_inn' => '7810453005', 'recipe_code' => 'M300', 'planned' => '6.00', 'actual' => '6.00', 'price' => '6200.00'],
            ['number' => self::ORDER_PREFIX . '0909', 'date' => '2026-09-29', 'customer_inn' => '7721453001', 'recipe_code' => 'M350', 'planned' => '6.00', 'actual' => '6.00', 'price' => '6900.00'],
        ];
    }

    public function safeUp(): void
    {
        $adminId = (new Query())->from('{{%admin_users}}')->select('id')->orderBy(['id' => SORT_ASC])->scalar($this->db);
        if ($adminId === false) {
            throw new \RuntimeException('Не найден пользователь в таблице admin_users.');
        }
        $adminId = (int) $adminId;

        $defaultWarehouseId = (new Query())->from('{{%warehouses}}')->select('id')->orderBy(['id' => SORT_ASC])->scalar($this->db);
        if ($defaultWarehouseId === false) {
            throw new \RuntimeException('Не найден ни один склад.');
        }
        $defaultWarehouseId = (int) $defaultWarehouseId;

        $posting = new ProductionOrderPostingService(new StockLedger($this->db));

        foreach ($this->orders() as $def) {
            $exists = (new Query())
                ->from('{{%production_orders}}')
                ->where(['order_number' => $def['number']])
                ->exists($this->db);
            if ($exists) {
                continue;
            }

            $customerId = (new Query())
                ->from('{{%customers}}')
                ->select('id')
                ->where(['inn' => $def['customer_inn']])
                ->scalar($this->db);
            if ($customerId === false) {
                throw new \RuntimeException("Покупатель с ИНН «{$def['customer_inn']}» не найден.");
            }

            $recipeId = (new Query())
                ->from('{{%recipes}}')
                ->select('id')
                ->where(['code' => $def['recipe_code'], 'is_active' => 1])
                ->scalar($this->db);
            if ($recipeId === false) {
                throw new \RuntimeException("Активный рецепт «{$def['recipe_code']}» не найден.");
            }

            $amount = bcmul($def['actual'], $def['price'], 2);

            $this->insert('{{%production_orders}}', [
                'order_number' => $def['number'],
                'doc_date' => $def['date'],
                'customer_id' => (int) $customerId,
                'recipe_id' => (int) $recipeId,
                'default_warehouse_id' => $defaultWarehouseId,
                'planned_quantity' => $def['planned'],
                'actual_quantity' => $def['actual'],
                'status' => DocumentStatus::Draft->value,
                'price' => $def['price'],
                'amount' => $amount,
                'created_by' => $adminId,
            ]);
            $orderId = (int) $this->db->getLastInsertID();

            $posting->post($orderId);

            $this->update(
                '{{%production_orders}}',
                ['posted_at' => $def['date'] . ' 14:00:00.000000'],
                ['id' => $orderId],
            );
        }
    }

    public function safeDown(): void
    {
        $orders = (new Query())
            ->from('{{%production_orders}}')
            ->select(['id', 'status'])
            ->where(['like', 'order_number', self::ORDER_PREFIX . '%', false])
            ->all($this->db);

        if ($orders === []) {
            return;
        }

        $orderIds = array_map(static fn (array $o): int => (int) $o['id'], $orders);
        $statusById = [];
        foreach ($orders as $o) {
            $statusById[(int) $o['id']] = (string) $o['status'];
        }

        $consumptions = (new Query())
            ->from('{{%production_consumptions}}')
            ->select(['production_order_id', 'material_id', 'warehouse_id', 'quantity'])
            ->where(['production_order_id' => $orderIds])
            ->all($this->db);

        $ledger = new StockLedger($this->db);
        foreach ($consumptions as $row) {
            $oid = (int) $row['production_order_id'];
            if ($statusById[$oid] === DocumentStatus::Posted->value) {
                $ledger->applyDelta(
                    (int) $row['material_id'],
                    (int) $row['warehouse_id'],
                    (string) $row['quantity'],
                );
            }
        }

        // Триггер trg_no_delete_production_consumptions запрещает DELETE для posted/reversed.
        $this->update(
            '{{%production_orders}}',
            ['status' => DocumentStatus::Draft->value, 'posted_at' => null],
            ['id' => $orderIds],
        );
        $this->delete('{{%production_consumptions}}', ['production_order_id' => $orderIds]);
        $this->delete('{{%production_orders}}', ['id' => $orderIds]);
    }
}
