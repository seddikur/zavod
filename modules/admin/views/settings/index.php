<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var app\modules\admin\models\SettingSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

use app\modules\admin\widgets\CrudIndexWidget;

$this->title = 'Настройки';

echo CrudIndexWidget::widget([
    'title' => $this->title,
    'subtitle' => 'Ключ-значение настроек сайта',
    'pjaxId' => 'settings-pjax',
    'emptyText' => 'Настроек пока нет',
    'searchModel' => $searchModel,
    'dataProvider' => $dataProvider,
    'gridColumns' => [
        [
            'attribute' => 'id',
            'headerOptions' => ['style' => 'width:70px'],
        ],
        'key',
        [
            'attribute' => 'value',
            'format' => 'ntext',
            'contentOptions' => ['class' => 'text-break', 'style' => 'max-width:280px'],
        ],
        'description',
    ],
]);
