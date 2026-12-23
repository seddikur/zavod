<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var app\modules\admin\models\AdminLoginLogSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

use app\modules\admin\widgets\CrudIndexWidget;

$this->title = 'Журнал входов';

echo CrudIndexWidget::widget([
    'title' => $this->title,
    'subtitle' => 'История авторизаций администраторов',
    'pjaxId' => 'login-log-pjax',
    'emptyText' => 'Записей пока нет',
    'showCreate' => false,
    'crudActions' => ['view', 'delete'],
    'searchModel' => $searchModel,
    'dataProvider' => $dataProvider,
    'gridColumns' => [
        [
            'attribute' => 'id',
            'headerOptions' => ['style' => 'width:70px'],
        ],
        'username',
        'ip',
        [
            'attribute' => 'user_agent',
            'format' => 'ntext',
            'contentOptions' => ['class' => 'text-break', 'style' => 'max-width:320px'],
        ],
        [
            'attribute' => 'created_at',
            'format' => ['datetime', 'php:d.m.Y H:i:s'],
            'filter' => false,
        ],
    ],
]);
