<?php

declare(strict_types=1);

namespace app\models\inventory;

use yii\db\ActiveRecord;

/**
 * @property int $id
 * @property int $receipt_id
 * @property int $material_id
 * @property string $quantity
 * @property int $unit_id
 * @property string $price
 * @property string $amount
 */
class ReceiptItem extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%receipt_items}}';
    }

    public function rules(): array
    {
        return [
            [['material_id', 'quantity', 'unit_id', 'price'], 'required'],
            [['receipt_id'], 'required', 'on' => self::SCENARIO_DEFAULT],
            [['receipt_id', 'material_id', 'unit_id'], 'integer'],
            [['quantity'], 'number', 'min' => 0.01],
            [['price', 'amount'], 'number', 'min' => 0],
        ];
    }

    public function scenarios(): array
    {
        $scenarios = parent::scenarios();
        $scenarios['form'] = ['material_id', 'quantity', 'unit_id', 'price', 'amount'];

        return $scenarios;
    }

    public function attributeLabels(): array
    {
        return [
            'material_id' => 'Материал',
            'quantity' => 'Количество',
            'unit_id' => 'Единица',
            'price' => 'Цена за кг',
            'amount' => 'Сумма',
        ];
    }

    public function beforeValidate(): bool
    {
        if (!parent::beforeValidate()) {
            return false;
        }

        if ($this->price === null || $this->price === '') {
            $this->price = '0.00';
        }
        if ($this->quantity !== null && $this->quantity !== '' && $this->price !== null) {
            $this->amount = bcmul((string) $this->quantity, (string) $this->price, 2);
        }

        return true;
    }
}
