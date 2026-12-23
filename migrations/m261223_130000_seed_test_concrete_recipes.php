<?php

declare(strict_types=1);

use app\services\inventory\ConcretePresetSeeder;
use app\services\inventory\UnitRegistry;
use yii\db\Migration;
use yii\db\Query;

/**
 * Тестовые рецепты бетона (М300, М350) на 1 м³.
 * Если справочник материалов пустой (чистый прогон миграций), сначала загружается пресет бетона.
 */
class m261223_130000_seed_test_concrete_recipes extends Migration
{
    private const RECIPE_CODES = ['M300', 'M350'];

    public function safeUp(): void
    {
        UnitRegistry::ensureDbRows();

        if (!(new Query())->from('{{%materials}}')->exists($this->db)) {
            (new ConcretePresetSeeder())->seedInto($this->db);
        }

        $m3UnitId = UnitRegistry::cubicMeterId();

        $recipes = [
            [
                'code' => 'M300',
                'name' => 'Бетон М300 (В22,5)',
                'recipe_date' => '2026-08-01',
                'items' => [
                    ['CEM-M500', '360.00'],
                    ['SAND-WASHED', '740.00'],
                    ['CRUSH-GRAN-5-20', '1100.00'],
                    ['WATER-TECH', '185.00'],
                    ['ADD-PLAST', '2.50'],
                ],
            ],
            [
                'code' => 'M350',
                'name' => 'Бетон М350 (В25)',
                'recipe_date' => '2026-08-05',
                'items' => [
                    ['CEM-M500', '410.00'],
                    ['SAND-RIVER', '710.00'],
                    ['CRUSH-GRAN-5-20', '1080.00'],
                    ['WATER-TECH', '175.00'],
                    ['ADD-SUPERPLAST', '3.20'],
                ],
            ],
        ];

        foreach ($recipes as $def) {
            $exists = (new Query())
                ->from('{{%recipes}}')
                ->where(['code' => $def['code']])
                ->exists($this->db);
            if ($exists) {
                continue;
            }

            $resolvedItems = [];
            foreach ($def['items'] as [$materialCode, $qtyKg]) {
                $material = (new Query())
                    ->from('{{%materials}}')
                    ->select(['id', 'unit_id'])
                    ->where(['code' => $materialCode])
                    ->one($this->db);
                if ($material === false) {
                    throw new \RuntimeException(
                        "Материал с кодом «{$materialCode}» не найден."
                    );
                }
                $resolvedItems[] = [
                    'material_id' => (int) $material['id'],
                    'quantity' => $qtyKg,
                    'unit_id' => (int) $material['unit_id'],
                ];
            }

            $this->insert('{{%recipes}}', [
                'code' => $def['code'],
                'name' => $def['name'],
                'output_quantity' => '1.00',
                'output_unit_id' => $m3UnitId,
                'recipe_date' => $def['recipe_date'],
                'is_active' => 1,
            ]);
            $recipeId = (int) $this->db->getLastInsertID();

            foreach ($resolvedItems as $item) {
                $this->insert('{{%recipe_items}}', [
                    'recipe_id' => $recipeId,
                    'material_id' => $item['material_id'],
                    'quantity' => $item['quantity'],
                    'unit_id' => $item['unit_id'],
                ]);
            }
        }
    }

    public function safeDown(): void
    {
        $recipeIds = (new Query())
            ->from('{{%recipes}}')
            ->select('id')
            ->where(['code' => self::RECIPE_CODES])
            ->column($this->db);

        if ($recipeIds === []) {
            return;
        }

        $usedIds = (new Query())
            ->from('{{%production_orders}}')
            ->select('recipe_id')
            ->where(['recipe_id' => $recipeIds])
            ->column($this->db);

        $deletableIds = array_values(array_diff($recipeIds, $usedIds));
        if ($deletableIds === []) {
            return;
        }

        $this->delete('{{%recipe_items}}', ['recipe_id' => $deletableIds]);
        $this->delete('{{%recipes}}', ['id' => $deletableIds]);
    }
}
