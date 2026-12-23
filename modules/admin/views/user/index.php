<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var app\modules\admin\models\UserSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

use app\models\User;
use app\modules\admin\widgets\CrudIndexWidget;
use yii\helpers\Html;

$this->title = 'Пользователи';

echo CrudIndexWidget::widget([
    'title' => $this->title,
    'subtitle' => 'Пользователи фронтового сайта',
    'pjaxId' => 'users-pjax',
    'emptyText' => 'Пользователей пока нет',
    'searchModel' => $searchModel,
    'dataProvider' => $dataProvider,
    'gridColumns' => [
        [
            'attribute' => 'id',
            'headerOptions' => ['style' => 'width:70px'],
        ],
        'phone',
        'email',
        [
            'attribute' => 'first_name',
            'label' => 'Имя',
            'value' => static fn (User $model) => $model->getFullName(),
        ],
        [
            'attribute' => 'status',
            'filter' => User::statusOptions(),
            'format' => 'raw',
            'value' => static fn (User $model) => Html::tag(
                'span',
                Html::encode($model->getStatusLabel()),
                ['class' => 'cc-badge'],
            ),
        ],
        [
            'attribute' => 'created_at',
            'format' => ['datetime', 'php:d.m.Y H:i'],
            'filter' => false,
        ],
    ],
]);
