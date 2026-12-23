<?php

declare(strict_types=1);

namespace app\models\inventory;

use app\services\inventory\UnitRegistry;
use yii\db\ActiveQuery;
use yii\db\ActiveRecord;

/**
 * @property int $id
 * @property string $code
 * @property string $name
 * @property int $category_id
 * @property int $unit_id
 * @property string|null $density_kg_per_l
 * @property int|null $default_warehouse_id
 * @property bool $is_active
 * @property string $created_at
 *
 * @property MaterialCategory|null $category
 */
class Material extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%materials}}';
    }

    public function rules(): array
    {
        return [
            [['code', 'name', 'category_id', 'unit_id'], 'required'],
            [['category_id', 'unit_id', 'default_warehouse_id'], 'integer'],
            [['is_active'], 'boolean'],
            [['density_kg_per_l'], 'number', 'min' => 0.0001],
            [
                ['density_kg_per_l'],
                'required',
                'when' => static fn (self $model): bool => UnitRegistry::isVolume((int) $model->unit_id),
                'whenClient' => 'function () { return false; }',
                'message' => 'Для литров и м³ укажите плотность, кг/л.',
            ],
            [['code'], 'string', 'max' => 50],
            [['name'], 'string', 'max' => 200],
            [['code'], 'unique'],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'code' => 'Код',
            'name' => 'Название',
            'category_id' => 'Категория',
            'unit_id' => 'Единица',
            'density_kg_per_l' => 'Плотность, кг/л',
            'default_warehouse_id' => 'Склад по умолчанию',
            'is_active' => 'Активен',
            'created_at' => 'Создан',
        ];
    }

    public function getCategory(): ActiveQuery
    {
        return $this->hasOne(MaterialCategory::class, ['id' => 'category_id']);
    }
}