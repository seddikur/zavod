<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var app\modules\admin\models\inventory\MaterialSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

use app\models\inventory\Material;
use app\models\inventory\MaterialCategory;
use app\modules\admin\widgets\CrudIndexWidget;
use app\modules\admin\widgets\tabs\CrudTabs;
use app\services\inventory\UnitRegistry;

$this->title = 'Материалы';

echo CrudIndexWidget::widget([
    'title' => $this->title,
    'pjaxId' => 'material-pjax',
    'emptyText' => 'Материалов пока нет',
    'searchModel' => $searchModel,
    'dataProvider' => $dataProvider,
    'tabs' => CrudTabs::fromDb(
        'category_id',
        MaterialCategory::class,
        showCounts: true,
    ),
    'gridColumns' => [
        ['attribute' => 'id', 'headerOptions' => ['style' => 'width:70px']],
        'code',
        'name',
        [
            'attribute' => 'category_id',
            'value' => static fn (Material $m): string => $m->category?->name ?? '—',
        ],
        [
            'attribute' => 'unit_id',
            'filter' => UnitRegistry::dropdownList(),
            'value' => static fn (Material $m): string => UnitRegistry::shortName((int) $m->unit_id),
        ],
        'density_kg_per_l',
        'is_active:boolean',
    ],
]);
