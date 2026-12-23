<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var array<int, array{label: string, url: string, active: bool}> $nav */
/** @var string $class */

use yii\helpers\Html;

$class = $class ?? 'nav';
?>
<nav class="<?= Html::encode($class) ?>" aria-label="Основная навигация">
    <?php foreach ($nav as $item): ?>
        <a href="<?= Html::encode($item['url']) ?>"<?= $item['active'] ? ' class="is-active"' : '' ?>>
            <?= Html::encode($item['label']) ?>
        </a>
    <?php endforeach ?>
</nav>
