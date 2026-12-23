<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var app\modules\admin\models\PageViewSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

use app\models\PageView;
use app\modules\admin\widgets\CrudIndexWidget;
use yii\helpers\Html;

$this->title = 'Просмотры страниц';

echo CrudIndexWidget::widget([
    'title' => $this->title,
    'subtitle' => 'Журнал посещений публичных страниц и UTM',
    'pjaxId' => 'page-view-pjax',
    'emptyText' => 'Просмотров пока нет',
    'showCreate' => false,
    'crudActions' => ['view', 'delete'],
    'searchModel' => $searchModel,
    'dataProvider' => $dataProvider,
    'gridColumns' => [
        [
            'attribute' => 'id',
            'headerOptions' => ['style' => 'width:70px'],
        ],
        [
            'attribute' => 'path',
            'contentOptions' => ['class' => 'text-break', 'style' => 'max-width:220px'],
        ],
        'route',
        'utm_source',
        'utm_medium',
        'ip',
        [
            'attribute' => 'is_bot',
            'filter' => [0 => 'Нет', 1 => 'Да'],
            'format' => 'raw',
            'value' => static fn (PageView $model) => Html::tag(
                'span',
                $model->is_bot ? 'Да' : 'Нет',
                ['class' => 'cc-badge'],
            ),
        ],
        [
            'attribute' => 'created_at',
            'format' => ['datetime', 'php:d.m.Y H:i:s'],
            'filter' => false,
        ],
    ],
]);
