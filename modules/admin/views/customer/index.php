<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var app\modules\admin\models\inventory\CustomerSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

use app\modules\admin\widgets\CrudIndexWidget;

$this->title = 'Заказчики';

echo CrudIndexWidget::widget([
    'title' => $this->title,
    'pjaxId' => 'customer-pjax',
    'emptyText' => 'Заказчиков пока нет',
    'searchModel' => $searchModel,
    'dataProvider' => $dataProvider,
    'gridColumns' => [
        ['attribute' => 'id', 'headerOptions' => ['style' => 'width:70px']],
        'name',
        'inn',
        'is_active:boolean',
    ],
]);
