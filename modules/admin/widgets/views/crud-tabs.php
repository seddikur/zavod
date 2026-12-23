<?php

declare(strict_types=1);

/**
 * @var yii\web\View $this
 * @var app\modules\admin\widgets\CrudIndexWidget $widget
 * @var list<app\modules\admin\widgets\tabs\TabItem> $tabItems
 * @var string|null $currentTab
 */

use yii\helpers\Html;

if ($tabItems === []) {
    return;
}
?>
<nav class="cc-tabs" aria-label="Фильтр списка">
    <ul class="cc-tabs__list" role="tablist">
        <?php foreach ($tabItems as $item): ?>
            <?php
            $isAll = $item->value === '';
            $active = $widget->isTabActive($isAll ? null : $item->value);
            $url = $widget->tabUrl($isAll ? null : $item->value);
            ?>
            <li class="cc-tabs__item" role="presentation">
                <?= Html::a(
                    Html::encode($item->label)
                    . ($item->count !== null
                        ? ' ' . Html::tag('span', (string) $item->count, ['class' => 'cc-tabs__count'])
                        : ''),
                    $url,
                    [
                        'class' => 'cc-tabs__link' . ($active ? ' is-active' : ''),
                        'role' => 'tab',
                        'aria-selected' => $active ? 'true' : 'false',
                        'encode' => false,
                    ],
                ) ?>
            </li>
        <?php endforeach; ?>
    </ul>
</nav>
