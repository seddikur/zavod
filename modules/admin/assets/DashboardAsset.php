<?php

declare(strict_types=1);

namespace app\modules\admin\assets;

use yii\web\AssetBundle;
use yii\web\View;

/**
 * Локальные ассеты дашборда: Chart.js и скрипт графиков.
 */
class DashboardAsset extends AssetBundle
{
    public $basePath = '@webroot';
    public $baseUrl = '@web';
    public $css = [
        'css/admin-dashboard.css',
    ];
    public $js = [
        'vendor/chartjs/chart.umd.min.js',
        'js/admin-dashboard-charts.js',
    ];
    public $jsOptions = [
        'position' => View::POS_END,
    ];
    public $depends = [
        AdminAsset::class,
    ];
}
