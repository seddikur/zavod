<?php

declare(strict_types=1);

namespace app\services\inventory;

use Yii;
use yii\db\Exception;
use yii\db\Query;

/**
 * Сидер пресета «бетон»: категории, материалы, склады и рецепт М200.
 */
final class ConcretePresetSeeder
{
    public function seed(bool $force = false): void
    {
        $db = Yii::$app->db;
        UnitRegistry::ensureDbRows();

        $exists = (new Query())->from('{{%material_categories}}')->exists($db);
        if ($exists && !$force) {
            echo "Справочники уже заполнены. Используйте --force для повторной загрузки пресета «бетон».\n";
            return;
        }

        if ($exists && $force) {
            $this->clearReferenceData($db);
        }

        $transaction = $db->beginTransaction();
        try {
            $warehouseIds = $this->insertWarehouses($db);
            $categoryIds = $this->insertCategories($db);
            $this->insertMaterials($db, $warehouseIds, $categoryIds);
            $this->insertPartners($db);
            $this->insertDemoRecipe($db, $warehouseIds);
            $transaction->commit();
            echo "Пресет «бетон» успешно загружен.\n";
        } catch (Exception $e) {
            $transaction->rollBack();
            throw $e;
        }
    }

    /**
     * @return array<string, int>
     */
    private function insertWarehouses(\yii\db\Connection $db): array
    {
        $map = [];
        foreach (
            [
                'cement' => 'Силос цемента',
                'gravel' => 'Бункер щебня',
                'sand' => 'Бункер песка',
                'water' => 'Ёмкость воды',
                'chem' => 'Склад химических добавок',
                'mineral' => 'Склад минеральных добавок',
                'rebar' => 'Склад арматуры',
                'special' => 'Склад спецматериалов',
            ] as $key => $name
        ) {
            $db->createCommand()->insert('{{%warehouses}}', [
                'name' => $name,
                'is_active' => 1,
            ])->execute();
            $map[$key] = (int) $db->getLastInsertID();
        }

        return $map;
    }

    /**
     * @return array<string, int>
     */
    private function insertCategories(\yii\db\Connection $db): array
    {
        $map = [];
        foreach (
            [
                'binder' => 'Вяжущие',
                'coarse' => 'Крупные заполнители (щебень/гравий)',
                'fine' => 'Мелкие заполнители (песок)',
                'water' => 'Вода',
                'chem' => 'Химические добавки',
                'mineral' => 'Минеральные добавки',
                'rebar' => 'Армирующие материалы',
                'special' => 'Добавки/материалы для специальных бетонов',
            ] as $key => $name
        ) {
            $db->createCommand()->insert('{{%material_categories}}', ['name' => $name])->execute();
            $map[$key] = (int) $db->getLastInsertID();
        }

        return $map;
    }

    /**
     * @param array<string, int> $warehouseIds
     * @param array<string, int> $categoryIds
     */
    private function insertMaterials(\yii\db\Connection $db, array $warehouseIds, array $categoryIds): void
    {
        $kg = UnitRegistry::kgId();
        $liter = UnitRegistry::literId();

        foreach ($this->materialRows() as $row) {
            $isWater = $row['category'] === 'water';
            $db->createCommand()->insert('{{%materials}}', [
                'code' => $row['code'],
                'name' => $row['name'],
                'category_id' => $categoryIds[$row['category']],
                'unit_id' => $isWater ? $liter : $kg,
                'density_kg_per_l' => $isWater ? '1.0000' : null,
                'default_warehouse_id' => $warehouseIds[$row['warehouse']],
                'is_active' => 1,
            ])->execute();
        }
    }

    /**
     * @return list<array{code: string, name: string, category: string, warehouse: string}>
     */
    private function materialRows(): array
    {
        return [
            ['code' => 'CEM-M400', 'name' => 'Цемент ПЦ М400 (ЦЕМ I 32,5)', 'category' => 'binder', 'warehouse' => 'cement'],
            ['code' => 'CEM-M500', 'name' => 'Цемент ПЦ М500 (ЦЕМ I 42,5)', 'category' => 'binder', 'warehouse' => 'cement'],
            ['code' => 'CEM-M500-D', 'name' => 'Цемент ПЦ М500 Д0/Д20', 'category' => 'binder', 'warehouse' => 'cement'],
            ['code' => 'CEM-BTC', 'name' => 'Цемент быстротвердеющий (БТЦ)', 'category' => 'binder', 'warehouse' => 'cement'],
            ['code' => 'CEM-SULF', 'name' => 'Цемент сульфатостойкий', 'category' => 'binder', 'warehouse' => 'cement'],
            ['code' => 'CEM-WHITE', 'name' => 'Цемент белый', 'category' => 'binder', 'warehouse' => 'cement'],
            ['code' => 'CEM-ALUM', 'name' => 'Цемент глинозёмистый', 'category' => 'binder', 'warehouse' => 'cement'],
            ['code' => 'LIME-BUILD', 'name' => 'Известь строительная (гидратная/негашёная)', 'category' => 'binder', 'warehouse' => 'cement'],
            ['code' => 'GYPSUM-BUILD', 'name' => 'Гипс строительный', 'category' => 'binder', 'warehouse' => 'cement'],

            ['code' => 'CRUSH-GRAN-5-10', 'name' => 'Щебень гранитный фр. 5–10', 'category' => 'coarse', 'warehouse' => 'gravel'],
            ['code' => 'CRUSH-GRAN-5-20', 'name' => 'Щебень гранитный фр. 5–20', 'category' => 'coarse', 'warehouse' => 'gravel'],
            ['code' => 'CRUSH-GRAN-10-20', 'name' => 'Щебень гранитный фр. 10–20', 'category' => 'coarse', 'warehouse' => 'gravel'],
            ['code' => 'CRUSH-GRAN-20-40', 'name' => 'Щебень гранитный фр. 20–40', 'category' => 'coarse', 'warehouse' => 'gravel'],
            ['code' => 'CRUSH-GRAN-40-70', 'name' => 'Щебень гранитный фр. 40–70', 'category' => 'coarse', 'warehouse' => 'gravel'],
            ['code' => 'CRUSH-LIME-5-20', 'name' => 'Щебень известняковый фр. 5–20', 'category' => 'coarse', 'warehouse' => 'gravel'],
            ['code' => 'CRUSH-LIME-20-40', 'name' => 'Щебень известняковый фр. 20–40', 'category' => 'coarse', 'warehouse' => 'gravel'],
            ['code' => 'CRUSH-DOL-5-20', 'name' => 'Щебень доломитовый фр. 5–20', 'category' => 'coarse', 'warehouse' => 'gravel'],
            ['code' => 'CRUSH-RECYCLED', 'name' => 'Щебень вторичный (бетонный)', 'category' => 'coarse', 'warehouse' => 'gravel'],
            ['code' => 'GRAVEL-5-20', 'name' => 'Гравий фр. 5–20', 'category' => 'coarse', 'warehouse' => 'gravel'],
            ['code' => 'GRAVEL-20-40', 'name' => 'Гравий фр. 20–40', 'category' => 'coarse', 'warehouse' => 'gravel'],
            ['code' => 'GRAVEL-CLAYDITE', 'name' => 'Гравий керамзитовый (фракции)', 'category' => 'coarse', 'warehouse' => 'gravel'],
            ['code' => 'CRUSH-CLAYDITE', 'name' => 'Щебень керамзитовый', 'category' => 'coarse', 'warehouse' => 'gravel'],

            ['code' => 'SAND-PIT', 'name' => 'Песок карьерный', 'category' => 'fine', 'warehouse' => 'sand'],
            ['code' => 'SAND-RIVER', 'name' => 'Песок речной', 'category' => 'fine', 'warehouse' => 'sand'],
            ['code' => 'SAND-WASHED', 'name' => 'Песок намывной', 'category' => 'fine', 'warehouse' => 'sand'],
            ['code' => 'SAND-QUARTZ', 'name' => 'Песок кварцевый', 'category' => 'fine', 'warehouse' => 'sand'],
            ['code' => 'SAND-CRUSH-SCREEN', 'name' => 'Песок из отсевов дробления', 'category' => 'fine', 'warehouse' => 'sand'],
            ['code' => 'SAND-CLASS-I-II', 'name' => 'Песок для строительных работ (класс I/II)', 'category' => 'fine', 'warehouse' => 'sand'],
            ['code' => 'SCREEN-GRAN', 'name' => 'Отсев гранитный', 'category' => 'fine', 'warehouse' => 'sand'],
            ['code' => 'SCREEN-LIME', 'name' => 'Отсев известняковый', 'category' => 'fine', 'warehouse' => 'sand'],

            ['code' => 'WATER-TECH', 'name' => 'Вода техническая', 'category' => 'water', 'warehouse' => 'water'],
            ['code' => 'WATER-DRINK', 'name' => 'Вода питьевая', 'category' => 'water', 'warehouse' => 'water'],
            ['code' => 'WATER-RECYCLE', 'name' => 'Вода оборотная (после очистки)', 'category' => 'water', 'warehouse' => 'water'],

            ['code' => 'ADD-PLAST', 'name' => 'Пластификатор', 'category' => 'chem', 'warehouse' => 'chem'],
            ['code' => 'ADD-SUPERPLAST', 'name' => 'Суперпластификатор', 'category' => 'chem', 'warehouse' => 'chem'],
            ['code' => 'ADD-PLAST-ACC', 'name' => 'Пластификатор-ускоритель', 'category' => 'chem', 'warehouse' => 'chem'],
            ['code' => 'ADD-ACCEL', 'name' => 'Ускоритель схватывания', 'category' => 'chem', 'warehouse' => 'chem'],
            ['code' => 'ADD-RETARD', 'name' => 'Замедлитель схватывания', 'category' => 'chem', 'warehouse' => 'chem'],
            ['code' => 'ADD-AIR', 'name' => 'Воздухововлекающая добавка', 'category' => 'chem', 'warehouse' => 'chem'],
            ['code' => 'ADD-GAS', 'name' => 'Газообразующая добавка', 'category' => 'chem', 'warehouse' => 'chem'],
            ['code' => 'ADD-DEFOAM', 'name' => 'Пеногаситель', 'category' => 'chem', 'warehouse' => 'chem'],
            ['code' => 'ADD-ANTIFREEZE', 'name' => 'Противоморозная добавка', 'category' => 'chem', 'warehouse' => 'chem'],
            ['code' => 'ADD-HYDRO', 'name' => 'Гидрофобизирующая добавка', 'category' => 'chem', 'warehouse' => 'chem'],
            ['code' => 'ADD-WATER-RED', 'name' => 'Водоредуцирующая добавка', 'category' => 'chem', 'warehouse' => 'chem'],
            ['code' => 'ADD-SCC', 'name' => 'Добавка для самоуплотняющихся бетонов', 'category' => 'chem', 'warehouse' => 'chem'],
            ['code' => 'ADD-CORROSION', 'name' => 'Ингибитор коррозии арматуры', 'category' => 'chem', 'warehouse' => 'chem'],
            ['code' => 'ADD-PIGMENT', 'name' => 'Краситель (пигмент) для бетона', 'category' => 'chem', 'warehouse' => 'chem'],
            ['code' => 'ADD-STAB', 'name' => 'Добавка-стабилизатор', 'category' => 'chem', 'warehouse' => 'chem'],

            ['code' => 'MIN-FLYASH', 'name' => 'Зола-унос', 'category' => 'mineral', 'warehouse' => 'mineral'],
            ['code' => 'MIN-SILICA', 'name' => 'Микрокремнезём', 'category' => 'mineral', 'warehouse' => 'mineral'],
            ['code' => 'MIN-SLAG-GRAN', 'name' => 'Шлак доменный гранулированный', 'category' => 'mineral', 'warehouse' => 'mineral'],
            ['code' => 'MIN-SLAG-GROUND', 'name' => 'Шлак молотый', 'category' => 'mineral', 'warehouse' => 'mineral'],
            ['code' => 'MIN-LIME-FLOUR', 'name' => 'Известняковая мука', 'category' => 'mineral', 'warehouse' => 'mineral'],
            ['code' => 'MIN-DOL-FLOUR', 'name' => 'Доломитовая мука', 'category' => 'mineral', 'warehouse' => 'mineral'],
            ['code' => 'MIN-METAKAOLIN', 'name' => 'Метакаолин', 'category' => 'mineral', 'warehouse' => 'mineral'],
            ['code' => 'MIN-CEMENT-DUST', 'name' => 'Пыль цементная (фильтр-пыль)', 'category' => 'mineral', 'warehouse' => 'mineral'],

            ['code' => 'REBAR-STEEL', 'name' => 'Арматура стальная (классы А240, А400, А500С)', 'category' => 'rebar', 'warehouse' => 'rebar'],
            ['code' => 'REBAR-MESH', 'name' => 'Арматурная сетка', 'category' => 'rebar', 'warehouse' => 'rebar'],
            ['code' => 'FIBER-STEEL', 'name' => 'Стальная фибра', 'category' => 'rebar', 'warehouse' => 'rebar'],
            ['code' => 'FIBER-PP', 'name' => 'Полипропиленовая фибра', 'category' => 'rebar', 'warehouse' => 'rebar'],
            ['code' => 'FIBER-BASALT', 'name' => 'Базальтовая фибра', 'category' => 'rebar', 'warehouse' => 'rebar'],
            ['code' => 'FIBER-GLASS', 'name' => 'Стекловолокно (фибра)', 'category' => 'rebar', 'warehouse' => 'rebar'],
            ['code' => 'STRAND-STEEL', 'name' => 'Канат/прядь стальная', 'category' => 'rebar', 'warehouse' => 'rebar'],
            ['code' => 'EMBED-PARTS', 'name' => 'Закладные детали', 'category' => 'rebar', 'warehouse' => 'rebar'],

            ['code' => 'SPEC-CLAYDITE', 'name' => 'Керамзит (наполнитель)', 'category' => 'special', 'warehouse' => 'special'],
            ['code' => 'SPEC-PERLITE', 'name' => 'Перлит вспученный', 'category' => 'special', 'warehouse' => 'special'],
            ['code' => 'SPEC-EPS', 'name' => 'Пенополистирол гранулированный (для полистиролбетона)', 'category' => 'special', 'warehouse' => 'special'],
            ['code' => 'SPEC-FOAM', 'name' => 'Пенообразователь (для пенобетона)', 'category' => 'special', 'warehouse' => 'special'],
            ['code' => 'SPEC-AL-POWDER', 'name' => 'Газообразователь (алюминиевая пудра)', 'category' => 'special', 'warehouse' => 'special'],
            ['code' => 'SPEC-QUARTZ-DECOR', 'name' => 'Песок кварцевый для декоративного бетона', 'category' => 'special', 'warehouse' => 'special'],
            ['code' => 'SPEC-CRUSH-DECOR', 'name' => 'Щебень декоративный (мрамор, гранит)', 'category' => 'special', 'warehouse' => 'special'],
            ['code' => 'SPEC-GLASS', 'name' => 'Стекло дроблёное (для стеклобетона)', 'category' => 'special', 'warehouse' => 'special'],
        ];
    }

    /**
     * @param array<string, int> $warehouseIds
     */
    private function insertDemoRecipe(\yii\db\Connection $db, array $warehouseIds): void
    {
        $schema = $db->schema->getTableSchema('{{%recipes}}', true);
        if ($schema === null) {
            return;
        }

        if ((new Query())->from('{{%recipes}}')->where(['code' => 'M200'])->exists($db)) {
            return;
        }

        $lines = [
            ['CEM-M400', '290.00', $warehouseIds['cement']],
            ['SAND-RIVER', '775.00', $warehouseIds['sand']],
            ['CRUSH-GRAN-5-20', '1075.00', $warehouseIds['gravel']],
            ['WATER-TECH', '180.00', $warehouseIds['water']],
            ['ADD-PLAST', '1.00', $warehouseIds['chem']],
        ];

        $materialIds = [];
        $unitByMaterial = [];
        foreach ($lines as [$code]) {
            $row = (new Query())
                ->from('{{%materials}}')
                ->select(['id', 'unit_id'])
                ->where(['code' => $code])
                ->one($db);
            if ($row === false) {
                return;
            }
            $materialIds[$code] = (int) $row['id'];
            $unitByMaterial[$code] = (int) $row['unit_id'];
        }

        $db->createCommand()->insert('{{%recipes}}', [
            'code' => 'M200',
            'name' => 'Бетон М200',
            'output_quantity' => RecipeBatchConfig::batchM3(),
            'output_unit_id' => UnitRegistry::cubicMeterId(),
            'recipe_date' => date('Y-m-d'),
            'is_active' => 1,
        ])->execute();
        $recipeId = (int) $db->getLastInsertID();

        foreach ($lines as [$code, $qtyKg, $warehouseId]) {
            $db->createCommand()->insert('{{%recipe_items}}', [
                'recipe_id' => $recipeId,
                'material_id' => $materialIds[$code],
                'warehouse_id' => $warehouseId,
                'quantity' => $qtyKg,
                'unit_id' => $unitByMaterial[$code],
            ])->execute();
        }
    }

    private function insertPartners(\yii\db\Connection $db): void
    {
        $db->createCommand()->insert('{{%suppliers}}', [
            'name' => 'ООО «КарьерПоставка»',
            'inn' => '7700000001',
            'is_active' => 1,
        ])->execute();

        $db->createCommand()->insert('{{%customers}}', [
            'name' => 'ООО «СтройБетон»',
            'inn' => '7700000002',
            'is_active' => 1,
        ])->execute();
    }

    private function clearReferenceData(\yii\db\Connection $db): void
    {
        if ($db->schema->getTableSchema('{{%production_consumptions}}', true) !== null) {
            $db->createCommand()->delete('{{%production_consumptions}}')->execute();
            $db->createCommand()->delete('{{%production_orders}}')->execute();
        }
        if ($db->schema->getTableSchema('{{%receipt_items}}', true) !== null) {
            $db->createCommand()->delete('{{%receipt_items}}')->execute();
            $db->createCommand()->delete('{{%receipts}}')->execute();
        }
        if ($db->schema->getTableSchema('{{%adjustment_items}}', true) !== null) {
            $db->createCommand()->delete('{{%adjustment_items}}')->execute();
            $db->createCommand()->delete('{{%adjustments}}')->execute();
        }
        if ($db->schema->getTableSchema('{{%material_stock}}', true) !== null) {
            $db->createCommand()->delete('{{%material_stock}}')->execute();
        }
        if ($db->schema->getTableSchema('{{%recipe_items}}', true) !== null) {
            $db->createCommand()->delete('{{%recipe_items}}')->execute();
            $db->createCommand()->delete('{{%recipes}}')->execute();
        }
        $db->createCommand()->delete('{{%materials}}')->execute();
        $db->createCommand()->delete('{{%material_categories}}')->execute();
        $db->createCommand()->delete('{{%warehouses}}')->execute();
        $db->createCommand()->delete('{{%customers}}')->execute();
        $db->createCommand()->delete('{{%suppliers}}')->execute();
    }
}
