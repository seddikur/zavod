<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var app\modules\admin\models\AdminUserSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

use app\models\AdminUser;
use app\modules\admin\widgets\CrudIndexWidget;
use yii\helpers\Html;

$this->title = 'Администраторы';

echo CrudIndexWidget::widget([
    'title' => $this->title,
    'subtitle' => 'Учётные записи админ-панели',
    'pjaxId' => 'admin-users-pjax',
    'emptyText' => 'Администраторов пока нет',
    'searchModel' => $searchModel,
    'dataProvider' => $dataProvider,
    'gridColumns' => [
        [
            'attribute' => 'id',
            'headerOptions' => ['style' => 'width:70px'],
        ],
        'username',
        [
            'attribute' => 'role',
            'filter' => AdminUser::roleOptions(),
            'format' => 'raw',
            'value' => static fn (AdminUser $model) => Html::tag(
                'span',
                Html::encode($model->getRoleLabel()),
                ['class' => 'cc-badge'],
            ),
        ],
        [
            'attribute' => 'status',
            'filter' => AdminUser::statusOptions(),
            'format' => 'raw',
            'value' => static fn (AdminUser $model) => Html::tag(
                'span',
                Html::encode($model->getStatusLabel()),
                ['class' => 'cc-badge'],
            ),
        ],
        [
            'attribute' => 'last_login_at',
            'format' => ['datetime', 'php:d.m.Y H:i'],
            'filter' => false,
        ],
        'last_login_ip',
    ],
]);
