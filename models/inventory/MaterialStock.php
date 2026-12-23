<?php

declare(strict_types=1);

namespace app\models\inventory;

use yii\db\ActiveQuery;
use yii\db\ActiveRecord;

/**
 * @property int $material_id
 * @property string $quantity
 * @property string $updated_at
 *
 * @property-read Material|null $material
 */
class MaterialStock extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%material_stock}}';
    }

    public static function primaryKey(): array
    {
        return ['material_id'];
    }

    public function attributeLabels(): array
    {
        return [
            'material_id' => 'Материал',
            'quantity' => 'Остаток',
            'updated_at' => 'Обновлён',
        ];
    }

    public function getMaterial(): ActiveQuery
    {
        return $this->hasOne(Material::class, ['id' => 'material_id']);
    }
}
