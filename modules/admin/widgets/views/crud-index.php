<?php

declare(strict_types=1);

/**
 * @var yii\web\View $this
 * @var app\modules\admin\widgets\CrudIndexWidget $widget
 * @var list<app\modules\admin\widgets\tabs\TabItem> $tabItems
 * @var string|null $currentTab
 * @var array<int, mixed> $columns
 */

use app\modules\admin\widgets\CrudGridView;
use yii\widgets\Pjax;

echo $this->render('@app/modules/admin/views/_partials/page-header', [
    'title' => $widget->title,
    'subtitle' => $widget->subtitle,
    'actions' => $widget->showCreate ? [
        [
            'label' => $widget->createLabel,
            'url' => $widget->createUrl,
            'options' => ['class' => 'cc-btn-primary'],
        ],
    ] : [],
]);

$this->beginContent('@app/modules/admin/views/_partials/crud-card.php', ['padded' => false]);

Pjax::begin(['id' => $widget->pjaxId]);

if ($widget->tabs !== null) {
    echo $this->render('crud-tabs', [
        'widget' => $widget,
        'tabItems' => $tabItems,
        'currentTab' => $currentTab,
    ]);
}

echo CrudGridView::widget([
    'dataProvider' => $widget->dataProvider,
    'filterModel' => $widget->searchModel,
    'tableOptions' => ['class' => 'table table-hover mb-0'],
    'options' => ['class' => 'cc-grid cc-filters'],
    'layout' => "{items}\n{summary}\n{pager}",
    'emptyText' => '<div class="cc-empty">' . htmlspecialchars($widget->emptyText, ENT_QUOTES, 'UTF-8') . '</div>',
    'columns' => $columns,
    'preservedFilterAttributes' => $widget->preservedFilterAttributes(),
]);

Pjax::end();

$this->endContent();
