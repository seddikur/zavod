<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var app\modules\admin\models\inventory\SupplierSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

use app\modules\admin\widgets\CrudIndexWidget;

$this->title = 'Поставщики';

echo CrudIndexWidget::widget([
    'title' => $this->title,
    'pjaxId' => 'supplier-pjax',
    'emptyText' => 'Поставщиков пока нет',
    'searchModel' => $searchModel,
    'dataProvider' => $dataProvider,
    'gridColumns' => [
        ['attribute' => 'id', 'headerOptions' => ['style' => 'width:70px']],
        'name',
        'inn',
        'is_active:boolean',
    ],
]);
