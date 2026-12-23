<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var app\models\inventory\Recipe $model */
/** @var app\models\inventory\RecipeItem[] $items */

use app\models\inventory\Material;
use app\services\inventory\RecipeBatchConfig;
use app\services\inventory\UnitConverter;
use yii\bootstrap5\Html;

$this->title = 'Рецепт ' . $model->code;

$afterDetail = '<h3 class="h6 mt-4">Состав</h3><ul class="list-group">';
foreach ($items as $item) {
    $material = Material::findOne((int) $item->material_id);
    $name = $material !== null ? $material->name : ('#' . (int) $item->material_id);
    $qty = UnitConverter::formatFromKg((string) $item->quantity, (int) $item->unit_id, $material);
    $line = Html::encode($name) . ' — ' . Html::encode($qty);
    if ($item->warehouse_id) {
        $line .= ' (склад #' . (int) $item->warehouse_id . ')';
    }
    $afterDetail .= '<li class="list-group-item">' . $line . '</li>';
}
$afterDetail .= '</ul>';

echo $this->render('/_partials/inventory-entity-view', [
    'title' => $this->title,
    'subtitle' => $model->name,
    'model' => $model,
    'deleteConfirm' => 'Удалить рецепт?',
    'extraActions' => [
        ['label' => 'Новая версия', 'url' => ['new-version', 'id' => $model->id], 'options' => ['class' => 'cc-btn']],
    ],
    'detailAttributes' => [
        'id',
        'code',
        'name',
        [
            'label' => 'База расчёта состава',
            'value' => RecipeBatchConfig::batchLabel(),
        ],
        [
            'attribute' => 'recipe_date',
            'format' => ['date', 'php:d.m.Y'],
        ],
        'is_active:boolean',
    ],
    'afterDetail' => $afterDetail,
]);
