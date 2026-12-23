<?php

declare(strict_types=1);

use yii\db\Migration;

/**
 * Литры/м³ и плотность материала для перевода объёма в кг.
 */
class m261223_120000_volume_units_and_material_density extends Migration
{
    public function safeUp(): void
    {
        $materials = '{{%materials}}';
        $schema = $this->db->getTableSchema($materials, true);
        if ($schema !== null && $schema->getColumn('density_kg_per_l') === null) {
            $this->addColumn(
                $materials,
                'density_kg_per_l',
                $this->decimal(10, 4)->null()->after('unit_id'),
            );
        }

        $units = require dirname(__DIR__) . '/config/units.php';
        foreach ($units as $unit) {
            $this->upsert('{{%units}}', [
                'id' => (int) $unit['id'],
                'name' => $unit['name'],
                'short_name' => $unit['short_name'],
                'base_unit_id' => $unit['base_unit_id'],
                'factor' => $unit['factor'],
            ], [
                'name' => $unit['name'],
                'short_name' => $unit['short_name'],
                'base_unit_id' => $unit['base_unit_id'],
                'factor' => $unit['factor'],
            ]);
        }
    }

    public function safeDown(): void
    {
        $materials = '{{%materials}}';
        $schema = $this->db->getTableSchema($materials, true);
        if ($schema !== null && $schema->getColumn('density_kg_per_l') !== null) {
            $this->dropColumn($materials, 'density_kg_per_l');
        }

        $this->delete('{{%units}}', ['id' => [3, 4]]);
    }
}
