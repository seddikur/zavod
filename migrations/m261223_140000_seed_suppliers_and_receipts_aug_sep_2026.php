<?php

declare(strict_types=1);

use app\services\inventory\StockLedger;
use app\services\inventory\UnitRegistry;
use yii\db\Migration;
use yii\db\Query;

/**
 * Тестовые данные: 8 поставщиков и приходы материалов (4–6 партий от каждого) за август–сентябрь 2026.
 */
class m261223_140000_seed_suppliers_and_receipts_aug_sep_2026 extends Migration
{
    private const DOC_PREFIX = 'SEED-26-';

    /**
     * @return list<array{
     *     name: string,
     *     inn: string,
     *     warehouse: string,
     *     batches: list<array{doc: string, date: string, items: list<array{string, string, string}>}>
     * }>
     */
    private function dataset(): array
    {
        return [
            [
                'name' => 'ООО «ЕвроЦементСбыт»',
                'inn' => '7710452001',
                'warehouse' => 'Силос цемента',
                'batches' => [
                    ['doc' => self::DOC_PREFIX . '0801', 'date' => '2026-08-03', 'items' => [['CEM-M400', '28000.00', '9.20'], ['CEM-M500', '22000.00', '10.50']]],
                    ['doc' => self::DOC_PREFIX . '0802', 'date' => '2026-08-14', 'items' => [['CEM-M500', '30000.00', '10.50']]],
                    ['doc' => self::DOC_PREFIX . '0803', 'date' => '2026-08-27', 'items' => [['CEM-M400', '25000.00', '9.30'], ['CEM-M500-D', '15000.00', '10.80']]],
                    ['doc' => self::DOC_PREFIX . '0901', 'date' => '2026-09-09', 'items' => [['CEM-M500', '32000.00', '10.60']]],
                    ['doc' => self::DOC_PREFIX . '0902', 'date' => '2026-09-22', 'items' => [['CEM-M400', '26000.00', '9.35'], ['CEM-M500', '20000.00', '10.60']]],
                ],
            ],
            [
                'name' => 'АО «ГранитКарьер»',
                'inn' => '7805112002',
                'warehouse' => 'Бункер щебня',
                'batches' => [
                    ['doc' => self::DOC_PREFIX . '0804', 'date' => '2026-08-04', 'items' => [['CRUSH-GRAN-5-20', '45000.00', '1.85']]],
                    ['doc' => self::DOC_PREFIX . '0805', 'date' => '2026-08-12', 'items' => [['CRUSH-GRAN-5-20', '40000.00', '1.85'], ['CRUSH-GRAN-5-10', '18000.00', '2.10']]],
                    ['doc' => self::DOC_PREFIX . '0806', 'date' => '2026-08-24', 'items' => [['CRUSH-GRAN-20-40', '35000.00', '1.70']]],
                    ['doc' => self::DOC_PREFIX . '0903', 'date' => '2026-09-04', 'items' => [['CRUSH-GRAN-5-20', '48000.00', '1.90']]],
                    ['doc' => self::DOC_PREFIX . '0904', 'date' => '2026-09-15', 'items' => [['CRUSH-GRAN-5-20', '42000.00', '1.90'], ['CRUSH-GRAN-5-10', '20000.00', '2.15']]],
                    ['doc' => self::DOC_PREFIX . '0905', 'date' => '2026-09-26', 'items' => [['CRUSH-GRAN-20-40', '38000.00', '1.75']]],
                ],
            ],
            [
                'name' => 'ООО «НерудЩебень»',
                'inn' => '5024112003',
                'warehouse' => 'Бункер щебня',
                'batches' => [
                    ['doc' => self::DOC_PREFIX . '0807', 'date' => '2026-08-08', 'items' => [['CRUSH-LIME-5-20', '30000.00', '1.35']]],
                    ['doc' => self::DOC_PREFIX . '0808', 'date' => '2026-08-21', 'items' => [['GRAVEL-5-20', '28000.00', '1.60']]],
                    ['doc' => self::DOC_PREFIX . '0906', 'date' => '2026-09-07', 'items' => [['CRUSH-LIME-5-20', '32000.00', '1.38']]],
                    ['doc' => self::DOC_PREFIX . '0907', 'date' => '2026-09-21', 'items' => [['GRAVEL-5-20', '26000.00', '1.62']]],
                ],
            ],
            [
                'name' => 'ООО «РечПесок»',
                'inn' => '5032112004',
                'warehouse' => 'Бункер песка',
                'batches' => [
                    ['doc' => self::DOC_PREFIX . '0809', 'date' => '2026-08-02', 'items' => [['SAND-RIVER', '40000.00', '0.95'], ['SAND-WASHED', '30000.00', '1.05']]],
                    ['doc' => self::DOC_PREFIX . '0810', 'date' => '2026-08-11', 'items' => [['SAND-RIVER', '38000.00', '0.95']]],
                    ['doc' => self::DOC_PREFIX . '0811', 'date' => '2026-08-23', 'items' => [['SAND-WASHED', '35000.00', '1.05'], ['SAND-PIT', '25000.00', '0.75']]],
                    ['doc' => self::DOC_PREFIX . '0908', 'date' => '2026-09-03', 'items' => [['SAND-RIVER', '42000.00', '0.98']]],
                    ['doc' => self::DOC_PREFIX . '0909', 'date' => '2026-09-14', 'items' => [['SAND-WASHED', '36000.00', '1.08']]],
                    ['doc' => self::DOC_PREFIX . '0910', 'date' => '2026-09-25', 'items' => [['SAND-RIVER', '40000.00', '0.98'], ['SAND-PIT', '22000.00', '0.78']]],
                ],
            ],
            [
                'name' => 'МУП «ГорВодоканал»',
                'inn' => '7701112005',
                'warehouse' => 'Ёмкость воды',
                'batches' => [
                    ['doc' => self::DOC_PREFIX . '0812', 'date' => '2026-08-05', 'items' => [['WATER-TECH', '20000.00', '0.06']]],
                    ['doc' => self::DOC_PREFIX . '0813', 'date' => '2026-08-18', 'items' => [['WATER-TECH', '22000.00', '0.06']]],
                    ['doc' => self::DOC_PREFIX . '0814', 'date' => '2026-08-30', 'items' => [['WATER-TECH', '18000.00', '0.06'], ['WATER-DRINK', '5000.00', '0.08']]],
                    ['doc' => self::DOC_PREFIX . '0911', 'date' => '2026-09-12', 'items' => [['WATER-TECH', '24000.00', '0.06']]],
                    ['doc' => self::DOC_PREFIX . '0912', 'date' => '2026-09-24', 'items' => [['WATER-TECH', '20000.00', '0.06']]],
                ],
            ],
            [
                'name' => 'ООО «ПолиПластХим»',
                'inn' => '7106112006',
                'warehouse' => 'Склад химических добавок',
                'batches' => [
                    ['doc' => self::DOC_PREFIX . '0815', 'date' => '2026-08-06', 'items' => [['ADD-PLAST', '600.00', '145.00'], ['ADD-SUPERPLAST', '450.00', '185.00']]],
                    ['doc' => self::DOC_PREFIX . '0816', 'date' => '2026-08-19', 'items' => [['ADD-PLAST', '500.00', '145.00']]],
                    ['doc' => self::DOC_PREFIX . '0913', 'date' => '2026-09-02', 'items' => [['ADD-SUPERPLAST', '550.00', '188.00']]],
                    ['doc' => self::DOC_PREFIX . '0914', 'date' => '2026-09-16', 'items' => [['ADD-PLAST', '650.00', '148.00'], ['ADD-ANTIFREEZE', '400.00', '120.00']]],
                    ['doc' => self::DOC_PREFIX . '0915', 'date' => '2026-09-28', 'items' => [['ADD-SUPERPLAST', '500.00', '188.00']]],
                ],
            ],
            [
                'name' => 'ООО «МинералТрейд»',
                'inn' => '6671112007',
                'warehouse' => 'Склад минеральных добавок',
                'batches' => [
                    ['doc' => self::DOC_PREFIX . '0817', 'date' => '2026-08-09', 'items' => [['MIN-FLYASH', '8000.00', '4.50']]],
                    ['doc' => self::DOC_PREFIX . '0818', 'date' => '2026-08-25', 'items' => [['MIN-SILICA', '1200.00', '32.00'], ['MIN-LIME-FLOUR', '5000.00', '5.20']]],
                    ['doc' => self::DOC_PREFIX . '0916', 'date' => '2026-09-10', 'items' => [['MIN-FLYASH', '9000.00', '4.60']]],
                    ['doc' => self::DOC_PREFIX . '0917', 'date' => '2026-09-23', 'items' => [['MIN-LIME-FLOUR', '6000.00', '5.30']]],
                ],
            ],
            [
                'name' => 'ООО «СпецБетонСнаб»',
                'inn' => '5047112008',
                'warehouse' => 'Склад спецматериалов',
                'batches' => [
                    ['doc' => self::DOC_PREFIX . '0819', 'date' => '2026-08-07', 'items' => [['SPEC-CLAYDITE', '12000.00', '6.50']]],
                    ['doc' => self::DOC_PREFIX . '0820', 'date' => '2026-08-20', 'items' => [['SPEC-PERLITE', '2500.00', '18.00'], ['SPEC-FOAM', '300.00', '210.00']]],
                    ['doc' => self::DOC_PREFIX . '0918', 'date' => '2026-09-06', 'items' => [['SPEC-CLAYDITE', '14000.00', '6.60']]],
                    ['doc' => self::DOC_PREFIX . '0919', 'date' => '2026-09-18', 'items' => [['SPEC-PERLITE', '2000.00', '18.50']]],
                    ['doc' => self::DOC_PREFIX . '0920', 'date' => '2026-09-29', 'items' => [['SPEC-CLAYDITE', '10000.00', '6.60'], ['SPEC-FOAM', '250.00', '215.00']]],
                ],
            ],
        ];
    }

    public function safeUp(): void
    {
        UnitRegistry::ensureDbRows();

        $adminId = (new Query())->from('{{%admin_users}}')->select('id')->orderBy(['id' => SORT_ASC])->scalar($this->db);
        if ($adminId === false) {
            throw new \RuntimeException('Не найден пользователь в таблице admin_users.');
        }
        $adminId = (int) $adminId;

        $ledger = new StockLedger($this->db);

        foreach ($this->dataset() as $supplierDef) {
            $supplierId = (new Query())
                ->from('{{%suppliers}}')
                ->select('id')
                ->where(['inn' => $supplierDef['inn']])
                ->scalar($this->db);

            if ($supplierId === false) {
                $this->insert('{{%suppliers}}', [
                    'name' => $supplierDef['name'],
                    'inn' => $supplierDef['inn'],
                    'is_active' => 1,
                ]);
                $supplierId = (int) $this->db->getLastInsertID();
            } else {
                $supplierId = (int) $supplierId;
            }

            $warehouseId = (new Query())
                ->from('{{%warehouses}}')
                ->select('id')
                ->where(['name' => $supplierDef['warehouse']])
                ->scalar($this->db);
            if ($warehouseId === false) {
                throw new \RuntimeException(
                    "Склад «{$supplierDef['warehouse']}» не найден. Сначала выполните php yii plant/seed-concrete."
                );
            }
            $warehouseId = (int) $warehouseId;

            foreach ($supplierDef['batches'] as $batch) {
                $docExists = (new Query())
                    ->from('{{%receipts}}')
                    ->where(['doc_number' => $batch['doc']])
                    ->exists($this->db);
                if ($docExists) {
                    continue;
                }

                $resolvedItems = [];
                $totalAmount = '0.00';
                foreach ($batch['items'] as [$materialCode, $qtyKg, $price]) {
                    $material = (new Query())
                        ->from('{{%materials}}')
                        ->select(['id', 'unit_id'])
                        ->where(['code' => $materialCode])
                        ->one($this->db);
                    if ($material === false) {
                        throw new \RuntimeException(
                            "Материал с кодом «{$materialCode}» не найден. Сначала выполните php yii plant/seed-concrete."
                        );
                    }
                    $amount = bcmul($qtyKg, $price, 2);
                    $totalAmount = bcadd($totalAmount, $amount, 2);
                    $resolvedItems[] = [
                        'material_id' => (int) $material['id'],
                        'quantity' => $qtyKg,
                        'unit_id' => (int) $material['unit_id'],
                        'price' => $price,
                        'amount' => $amount,
                    ];
                }

                $postedAt = $batch['date'] . ' 10:00:00.000000';
                $this->insert('{{%receipts}}', [
                    'doc_number' => $batch['doc'],
                    'doc_date' => $batch['date'],
                    'supplier_id' => $supplierId,
                    'warehouse_id' => $warehouseId,
                    'status' => 'posted',
                    'total_amount' => $totalAmount,
                    'created_by' => $adminId,
                    'posted_at' => $postedAt,
                ]);
                $receiptId = (int) $this->db->getLastInsertID();

                foreach ($resolvedItems as $item) {
                    $this->insert('{{%receipt_items}}', [
                        'receipt_id' => $receiptId,
                        'material_id' => $item['material_id'],
                        'quantity' => $item['quantity'],
                        'unit_id' => $item['unit_id'],
                        'price' => $item['price'],
                        'amount' => $item['amount'],
                    ]);
                    $ledger->applyDelta($item['material_id'], $warehouseId, $item['quantity']);
                }
            }
        }
    }

    public function safeDown(): void
    {
        $receipts = (new Query())
            ->from('{{%receipts}}')
            ->select(['id', 'warehouse_id', 'status'])
            ->where(['like', 'doc_number', self::DOC_PREFIX . '%', false])
            ->all($this->db);

        $ledger = new StockLedger($this->db);

        if ($receipts !== []) {
            $receiptIds = array_map(static fn (array $r): int => (int) $r['id'], $receipts);
            $warehouseByReceipt = [];
            $statusByReceipt = [];
            foreach ($receipts as $r) {
                $id = (int) $r['id'];
                $warehouseByReceipt[$id] = (int) $r['warehouse_id'];
                $statusByReceipt[$id] = (string) $r['status'];
            }

            $items = (new Query())
                ->from('{{%receipt_items}}')
                ->select(['receipt_id', 'material_id', 'quantity'])
                ->where(['receipt_id' => $receiptIds])
                ->all($this->db);

            foreach ($items as $item) {
                $rid = (int) $item['receipt_id'];
                if ($statusByReceipt[$rid] === 'posted') {
                    $ledger->applyDelta(
                        (int) $item['material_id'],
                        $warehouseByReceipt[$rid],
                        bcmul((string) $item['quantity'], '-1', 2),
                    );
                }
            }

            // Триггер trg_no_delete_receipt_items запрещает DELETE для posted/reversed.
            $this->update('{{%receipts}}', ['status' => 'draft', 'posted_at' => null], ['id' => $receiptIds]);
            $this->delete('{{%receipt_items}}', ['receipt_id' => $receiptIds]);
            $this->delete('{{%receipts}}', ['id' => $receiptIds]);
        }

        $inns = array_map(static fn (array $s): string => $s['inn'], $this->dataset());
        $supplierIds = (new Query())
            ->from('{{%suppliers}}')
            ->select('id')
            ->where(['inn' => $inns])
            ->column($this->db);

        if ($supplierIds !== []) {
            $usedIds = (new Query())
                ->from('{{%receipts}}')
                ->select('supplier_id')
                ->where(['supplier_id' => $supplierIds])
                ->column($this->db);
            $deletable = array_values(array_diff($supplierIds, $usedIds));
            if ($deletable !== []) {
                $this->delete('{{%suppliers}}', ['id' => $deletable]);
            }
        }
    }
}
