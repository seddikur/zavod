<?php

declare(strict_types=1);

namespace app\modules\admin\models\inventory;

use app\models\inventory\MaterialStock;
use yii\base\Model;
use yii\data\ActiveDataProvider;

class MaterialStockSearch extends Model
{
    public int|string|null $material_id = null;
    public int|string|null $category_id = null;
    public ?string $material_name = null;

    public function rules(): array
    {
        return [
            [['material_id', 'category_id'], 'integer'],
            [['material_name'], 'safe'],
        ];
    }

    public function search(array $params): ActiveDataProvider
    {
        $query = MaterialStock::find()
            ->alias('ms')
            ->joinWith(['material m' => static fn ($q) => $q->with('category')]);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => ['pageSize' => 20],
            'sort' => [
                'defaultOrder' => ['material_id' => SORT_ASC],
                'attributes' => [
                    'material_id',
                    'material_name' => [
                        'asc' => ['m.name' => SORT_ASC],
                        'desc' => ['m.name' => SORT_DESC],
                    ],
                    'category_id' => [
                        'asc' => ['m.category_id' => SORT_ASC],
                        'desc' => ['m.category_id' => SORT_DESC],
                    ],
                    'quantity',
                    'updated_at',
                ],
            ],
        ]);

        $this->load($params);
        if (!$this->validate()) {
            $query->where('0=1');

            return $dataProvider;
        }

        $query->andFilterWhere([
            'ms.material_id' => $this->material_id,
            'm.category_id' => $this->category_id,
        ]);
        $query->andFilterWhere(['like', 'm.name', $this->material_name]);

        return $dataProvider;
    }
}
