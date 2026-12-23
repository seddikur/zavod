<?php

declare(strict_types=1);

namespace app\services\inventory;

use Yii;
use yii\db\Connection;
use yii\db\Exception;
use yii\db\Query;

/**
 * Сидер пресета «бетон»: категории, материалы, контрагенты и рецепт М200.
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
            $this->seedInto($db);
            $transaction->commit();
            echo "Пресет «бетон» успешно загружен.\n";
        } catch (Exception $e) {
            $transaction->rollBack();
            throw $e;
        }
    }

    /**
     * Заливает справочники пресета в переданное соединение (используется и в сидере, и в миграции).
     */
    public function seedInto(Connection $db): void
    {
        UnitRegistry::ensureDbRows();
        $categoryIds = $this->insertCategories($db);
        $this->insertMaterials($db, $categoryIds);
        $this->insertPartners($db);
        $this->insertDemoRecipe($db);
    }

    /**
     * @return array<string, int>
     */
    private function insertCategories(Connection $db): array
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
            $existingId = (new Query())
                ->from('{{%material_categories}}')
                ->select('id')
                ->where(['name' => $name])
                ->scalar($db);
            if ($existingId !== false) {
                $map[$key] = (int) $existingId;
                continue;
            }
            $db->createCommand()->insert('{{%material_categories}}', ['name' => $name])->execute();
            $map[$key] = (int) $db->getLastInsertID();
        }

        return $map;
    }

    /**
     * @param array<string, int> $categoryIds
     */
    private function insertMaterials(Connection $db, array $categoryIds): void
    {
        $kg = UnitRegistry::kgId();
        $liter = UnitRegistry::literId();

        foreach ($this->materialRows() as $row) {
            $exists = (new Query())
                ->from('{{%materials}}')
                ->where(['code' => $row['code']])
                ->exists($db);
            if ($exists) {
                continue;
            }
            $isWater = $row['category'] === 'water';
            $db->createCommand()->insert('{{%materials}}', [
                'code' => $row['code'],
                'name' => $row['name'],
                'category_id' => $categoryIds[$row['category']],
                'unit_id' => $isWater ? $liter : $kg,
                'density_kg_per_l' => $isWater ? '1.0000' : null,
                'is_active' => 1,
            ])->execute();
        }
    }

    /**
     * @return list<array{code: string, name: string, category: string}>
     */
    private function materialRows(): array
    {
        return [
            ['code' => 'CEM-M400', 'name' => 'Цемент ПЦ М400 (ЦЕМ I 32,5)', 'category' => 'binder'],
            ['code' => 'CEM-M500', 'name' => 'Цемент ПЦ М500 (ЦЕМ I 42,5)', 'category' => 'binder'],
            ['code' => 'CEM-M500-D', 'name' => 'Цемент ПЦ М500 Д0/Д20', 'category' => 'binder'],
            ['code' => 'CEM-BTC', 'name' => 'Цемент быстротвердеющий (БТЦ)', 'category' => 'binder'],
            ['code' => 'CEM-SULF', 'name' => 'Цемент сульфатостойкий', 'category' => 'binder'],
            ['code' => 'CEM-WHITE', 'name' => 'Цемент белый', 'category' => 'binder'],
            ['code' => 'CEM-ALUM', 'name' => 'Цемент глинозёмистый', 'category' => 'binder'],
            ['code' => 'LIME-BUILD', 'name' => 'Известь строительная (гидратная/негашёная)', 'category' => 'binder'],
            ['code' => 'GYPSUM-BUILD', 'name' => 'Гипс строительный', 'category' => 'binder'],

            ['code' => 'CRUSH-GRAN-5-10', 'name' => 'Щебень гранитный фр. 5–10', 'category' => 'coarse'],
            ['code' => 'CRUSH-GRAN-5-20', 'name' => 'Щебень гранитный фр. 5–20', 'category' => 'coarse'],
            ['code' => 'CRUSH-GRAN-10-20', 'name' => 'Щебень гранитный фр. 10–20', 'category' => 'coarse'],
            ['code' => 'CRUSH-GRAN-20-40', 'name' => 'Щебень гранитный фр. 20–40', 'category' => 'coarse'],
            ['code' => 'CRUSH-GRAN-40-70', 'name' => 'Щебень гранитный фр. 40–70', 'category' => 'coarse'],
            ['code' => 'CRUSH-LIME-5-20', 'name' => 'Щебень известняковый фр. 5–20', 'category' => 'coarse'],
            ['code' => 'CRUSH-LIME-20-40', 'name' => 'Щебень известняковый фр. 20–40', 'category' => 'coarse'],
            ['code' => 'CRUSH-DOL-5-20', 'name' => 'Щебень доломитовый фр. 5–20', 'category' => 'coarse'],
            ['code' => 'CRUSH-RECYCLED', 'name' => 'Щебень вторичный (бетонный)', 'category' => 'coarse'],
            ['code' => 'GRAVEL-5-20', 'name' => 'Гравий фр. 5–20', 'category' => 'coarse'],
            ['code' => 'GRAVEL-20-40', 'name' => 'Гравий фр. 20–40', 'category' => 'coarse'],
            ['code' => 'GRAVEL-CLAYDITE', 'name' => 'Гравий керамзитовый (фракции)', 'category' => 'coarse'],
            ['code' => 'CRUSH-CLAYDITE', 'name' => 'Щебень керамзитовый', 'category' => 'coarse'],

            ['code' => 'SAND-PIT', 'name' => 'Песок карьерный', 'category' => 'fine'],
            ['code' => 'SAND-RIVER', 'name' => 'Песок речной', 'category' => 'fine'],
            ['code' => 'SAND-WASHED', 'name' => 'Песок намывной', 'category' => 'fine'],
            ['code' => 'SAND-QUARTZ', 'name' => 'Песок кварцевый', 'category' => 'fine'],
            ['code' => 'SAND-CRUSH-SCREEN', 'name' => 'Песок из отсевов дробления', 'category' => 'fine'],
            ['code' => 'SAND-CLASS-I-II', 'name' => 'Песок для строительных работ (класс I/II)', 'category' => 'fine'],
            ['code' => 'SCREEN-GRAN', 'name' => 'Отсев гранитный', 'category' => 'fine'],
            ['code' => 'SCREEN-LIME', 'name' => 'Отсев известняковый', 'category' => 'fine'],

            ['code' => 'WATER-TECH', 'name' => 'Вода техническая', 'category' => 'water'],
            ['code' => 'WATER-DRINK', 'name' => 'Вода питьевая', 'category' => 'water'],
            ['code' => 'WATER-RECYCLE', 'name' => 'Вода оборотная (после очистки)', 'category' => 'water'],

            ['code' => 'ADD-PLAST', 'name' => 'Пластификатор', 'category' => 'chem'],
            ['code' => 'ADD-SUPERPLAST', 'name' => 'Суперпластификатор', 'category' => 'chem'],
            ['code' => 'ADD-PLAST-ACC', 'name' => 'Пластификатор-ускоритель', 'category' => 'chem'],
            ['code' => 'ADD-ACCEL', 'name' => 'Ускоритель схватывания', 'category' => 'chem'],
            ['code' => 'ADD-RETARD', 'name' => 'Замедлитель схватывания', 'category' => 'chem'],
            ['code' => 'ADD-AIR', 'name' => 'Воздухововлекающая добавка', 'category' => 'chem'],
            ['code' => 'ADD-GAS', 'name' => 'Газообразующая добавка', 'category' => 'chem'],
            ['code' => 'ADD-DEFOAM', 'name' => 'Пеногаситель', 'category' => 'chem'],
            ['code' => 'ADD-ANTIFREEZE', 'name' => 'Противоморозная добавка', 'category' => 'chem'],
            ['code' => 'ADD-HYDRO', 'name' => 'Гидрофобизирующая добавка', 'category' => 'chem'],
            ['code' => 'ADD-WATER-RED', 'name' => 'Водоредуцирующая добавка', 'category' => 'chem'],
            ['code' => 'ADD-SCC', 'name' => 'Добавка для самоуплотняющихся бетонов', 'category' => 'chem'],
            ['code' => 'ADD-CORROSION', 'name' => 'Ингибитор коррозии арматуры', 'category' => 'chem'],
            ['code' => 'ADD-PIGMENT', 'name' => 'Краситель (пигмент) для бетона', 'category' => 'chem'],
            ['code' => 'ADD-STAB', 'name' => 'Добавка-стабилизатор', 'category' => 'chem'],

            ['code' => 'MIN-FLYASH', 'name' => 'Зола-унос', 'category' => 'mineral'],
            ['code' => 'MIN-SILICA', 'name' => 'Микрокремнезём', 'category' => 'mineral'],
            ['code' => 'MIN-SLAG-GRAN', 'name' => 'Шлак доменный гранулированный', 'category' => 'mineral'],
            ['code' => 'MIN-SLAG-GROUND', 'name' => 'Шлак молотый', 'category' => 'mineral'],
            ['code' => 'MIN-LIME-FLOUR', 'name' => 'Известняковая мука', 'category' => 'mineral'],
            ['code' => 'MIN-DOL-FLOUR', 'name' => 'Доломитовая мука', 'category' => 'mineral'],
            ['code' => 'MIN-METAKAOLIN', 'name' => 'Метакаолин', 'category' => 'mineral'],
            ['code' => 'MIN-CEMENT-DUST', 'name' => 'Пыль цементная (фильтр-пыль)', 'category' => 'mineral'],

            ['code' => 'REBAR-STEEL', 'name' => 'Арматура стальная (классы А240, А400, А500С)', 'category' => 'rebar'],
            ['code' => 'REBAR-MESH', 'name' => 'Арматурная сетка', 'category' => 'rebar'],
            ['code' => 'FIBER-STEEL', 'name' => 'Стальная фибра', 'category' => 'rebar'],
            ['code' => 'FIBER-PP', 'name' => 'Полипропиленовая фибра', 'category' => 'rebar'],
            ['code' => 'FIBER-BASALT', 'name' => 'Базальтовая фибра', 'category' => 'rebar'],
            ['code' => 'FIBER-GLASS', 'name' => 'Стекловолокно (фибра)', 'category' => 'rebar'],
            ['code' => 'STRAND-STEEL', 'name' => 'Канат/прядь стальная', 'category' => 'rebar'],
            ['code' => 'EMBED-PARTS', 'name' => 'Закладные детали', 'category' => 'rebar'],

            ['code' => 'SPEC-CLAYDITE', 'name' => 'Керамзит (наполнитель)', 'category' => 'special'],
            ['code' => 'SPEC-PERLITE', 'name' => 'Перлит вспученный', 'category' => 'special'],
            ['code' => 'SPEC-EPS', 'name' => 'Пенополистирол гранулированный (для полистиролбетона)', 'category' => 'special'],
            ['code' => 'SPEC-FOAM', 'name' => 'Пенообразователь (для пенобетона)', 'category' => 'special'],
            ['code' => 'SPEC-AL-POWDER', 'name' => 'Газообразователь (алюминиевая пудра)', 'category' => 'special'],
            ['code' => 'SPEC-QUARTZ-DECOR', 'name' => 'Песок кварцевый для декоративного бетона', 'category' => 'special'],
            ['code' => 'SPEC-CRUSH-DECOR', 'name' => 'Щебень декоративный (мрамор, гранит)', 'category' => 'special'],
            ['code' => 'SPEC-GLASS', 'name' => 'Стекло дроблёное (для стеклобетона)', 'category' => 'special'],
        ];
    }

    private function insertDemoRecipe(Connection $db): void
    {
        $schema = $db->schema->getTableSchema('{{%recipes}}', true);
        if ($schema === null) {
            return;
        }

        if ((new Query())->from('{{%recipes}}')->where(['code' => 'M200'])->exists($db)) {
            return;
        }

        $lines = [
            ['CEM-M400', '290.00'],
            ['SAND-RIVER', '775.00'],
            ['CRUSH-GRAN-5-20', '1075.00'],
            ['WATER-TECH', '180.00'],
            ['ADD-PLAST', '1.00'],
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

        foreach ($lines as [$code, $qtyKg]) {
            $db->createCommand()->insert('{{%recipe_items}}', [
                'recipe_id' => $recipeId,
                'material_id' => $materialIds[$code],
                'quantity' => $qtyKg,
                'unit_id' => $unitByMaterial[$code],
            ])->execute();
        }
    }

    private function insertPartners(Connection $db): void
    {
        if (!(new Query())->from('{{%suppliers}}')->where(['inn' => '7700000001'])->exists($db)) {
            $db->createCommand()->insert('{{%suppliers}}', [
                'name' => 'ООО «КарьерПоставка»',
                'inn' => '7700000001',
                'is_active' => 1,
            ])->execute();
        }

        if (!(new Query())->from('{{%customers}}')->where(['inn' => '7700000002'])->exists($db)) {
            $db->createCommand()->insert('{{%customers}}', [
                'name' => 'ООО «СтройБетон»',
                'inn' => '7700000002',
                'is_active' => 1,
            ])->execute();
        }
    }

    private function clearReferenceData(Connection $db): void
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
        $db->createCommand()->delete('{{%customers}}')->execute();
        $db->createCommand()->delete('{{%suppliers}}')->execute();
    }
}
