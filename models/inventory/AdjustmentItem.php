<?php

declare(strict_types=1);

namespace app\models\inventory;

use yii\db\ActiveRecord;

/**
 * @property int $id
 * @property int $adjustment_id
 * @property int $material_id
 * @property string $quantity
 * @property int $unit_id
 */
class AdjustmentItem extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%adjustment_items}}';
    }

    public function rules(): array
    {
        return [
            [['material_id', 'quantity', 'unit_id'], 'required'],
            [['adjustment_id'], 'required', 'on' => self::SCENARIO_DEFAULT],
            [['adjustment_id', 'material_id', 'unit_id'], 'integer'],
            [['quantity'], 'number'],
            ['quantity', 'compare', 'compareValue' => 0, 'operator' => '!=', 'message' => 'Количество не может быть 0.'],
        ];
    }

    public function scenarios(): array
    {
        $scenarios = parent::scenarios();
        $scenarios['form'] = ['material_id', 'quantity', 'unit_id'];

        return $scenarios;
    }

    public function attributeLabels(): array
    {
        return [
            'material_id' => 'Материал',
            'quantity' => 'Количество',
            'unit_id' => 'Единица',
        ];
    }
}
