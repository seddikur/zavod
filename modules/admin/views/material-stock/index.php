<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var app\modules\admin\models\inventory\MaterialStockSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

use app\models\inventory\MaterialCategory;
use app\models\inventory\MaterialStock;
use app\modules\admin\widgets\CrudIndexWidget;
use app\modules\admin\widgets\tabs\CrudTabs;
use app\services\inventory\UnitConverter;

$this->title = 'Остатки';

echo CrudIndexWidget::widget([
    'title' => $this->title,
    'subtitle' => 'Остатки материалов по категориям',
    'pjaxId' => 'material-stock-pjax',
    'emptyText' => 'Остатков нет',
    'showCreate' => false,
    'crudActions' => [],
    'searchModel' => $searchModel,
    'dataProvider' => $dataProvider,
    'tabs' => CrudTabs::fromDb(
        'category_id',
        MaterialCategory::class,
    ),
    'gridColumns' => [
        [
            'attribute' => 'material_name',
            'label' => 'Материал',
            'value' => static fn (MaterialStock $s): string => $s->material?->name ?? ('#' . $s->material_id),
        ],
        [
            'attribute' => 'category_id',
            'label' => 'Категория',
            'filter' => false,
            'value' => static fn (MaterialStock $s): string => $s->material?->category?->name ?? '—',
        ],
        [
            'attribute' => 'quantity',
            'label' => 'Остаток',
            'value' => static function (MaterialStock $s): string {
                $material = $s->material;
                if ($material === null) {
                    return $s->quantity . ' кг';
                }

                return UnitConverter::formatFromKg((string) $s->quantity, (int) $material->unit_id, $material);
            },
        ],
        [
            'attribute' => 'updated_at',
            'format' => ['datetime', 'php:d.m.Y H:i'],
            'filter' => false,
        ],
    ],
]);
