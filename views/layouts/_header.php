<?php

declare(strict_types=1);

/** @var yii\web\View $this */

use yii\helpers\Html;
use yii\helpers\Url;

$t = Yii::$app->params['site'];
$action = Yii::$app->controller->action->id ?? '';
$ctaHref = Url::to(['/site/index', '#' => 'contacts']);

$nav = [
    [
        'label' => $t['nav']['services'],
        'url' => Url::to(['/site/index', '#' => 'services']),
        'active' => $action === 'index',
    ],
    [
        'label' => $t['nav']['cases'],
        'url' => Url::to(['/site/cases']),
        'active' => $action === 'cases',
    ],
    [
        'label' => $t['nav']['process'],
        'url' => Url::to(['/site/process']),
        'active' => $action === 'process',
    ],
    [
        'label' => $t['nav']['prices'],
        'url' => Url::to(['/site/prices']),
        'active' => $action === 'prices',
    ],
    [
        'label' => $t['nav']['faq'],
        'url' => Url::to(['/site/faq']),
        'active' => $action === 'faq',
    ],
    [
        'label' => $t['nav']['contacts'],
        'url' => $ctaHref,
        'active' => false,
    ],
];
?>
<header class="header">
    <div class="container header__inner">
        <?= $this->render('_logo', ['brand' => $t['common']['brand']]) ?>
        <?= $this->render('_nav', ['nav' => $nav, 'class' => 'nav']) ?>
        <div class="header__actions">
            <a href="<?= Html::encode($ctaHref) ?>" class="btn btn--accent">
                <?= Html::encode($t['nav']['ctaHeader']) ?>
            </a>
            <button
                type="button"
                class="nav-toggle"
                aria-controls="site-nav"
                aria-expanded="false"
                aria-label="Открыть меню"
            >
                <span class="nav-toggle__bars" aria-hidden="true">
                    <span></span>
                    <span></span>
                    <span></span>
                </span>
            </button>
        </div>
    </div>
</header>
<div class="nav-drawer" id="site-nav" hidden>
    <div class="nav-drawer__backdrop" data-nav-close></div>
    <div
        class="nav-drawer__panel"
        role="dialog"
        aria-modal="true"
        aria-label="Меню сайта"
    >
        <?= $this->render('_nav', ['nav' => $nav, 'class' => 'nav-drawer__nav']) ?>
        <a href="<?= Html::encode($ctaHref) ?>" class="btn btn--accent btn--block">
            <?= Html::encode($t['nav']['ctaHeader']) ?>
        </a>
    </div>
</div>
