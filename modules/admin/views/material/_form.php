<?php

declare(strict_types=1);

use app\services\inventory\UnitRegistry;
use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;
use yii\helpers\Json;

/** @var app\models\inventory\Material $model */
/** @var array<int, string> $categories */
/** @var array<int, string> $units */
/** @var array<int, string> $warehouses */

$volumeUnitIds = [];
foreach (array_keys($units) as $unitId) {
    if (UnitRegistry::isVolume((int) $unitId)) {
        $volumeUnitIds[] = (int) $unitId;
    }
}
?>
<?php $form = ActiveForm::begin(require Yii::getAlias('@app/modules/admin/views/_partials/cc-form-config.php')); ?>
<div class="row g-3">
    <div class="col-md-3"><?= $form->field($model, 'code')->textInput() ?></div>
    <div class="col-md-5"><?= $form->field($model, 'name')->textInput() ?></div>
    <div class="col-md-4"><?= $form->field($model, 'category_id')->dropDownList($categories, ['class' => 'form-select']) ?></div>
    <div class="col-md-4"><?= $form->field($model, 'unit_id')->dropDownList($units, ['class' => 'form-select', 'id' => 'material-unit-id']) ?></div>
    <div class="col-md-4" id="material-density-wrap">
        <?= $form->field($model, 'density_kg_per_l')->textInput([
            'inputmode' => 'decimal',
            'step' => '0.0001',
            'placeholder' => '1.0000',
        ])->hint('Обязательна для литров и м³. Для воды обычно 1.0000.') ?>
    </div>
    <div class="col-md-4"><?= $form->field($model, 'default_warehouse_id')->dropDownList($warehouses, ['class' => 'form-select', 'prompt' => '']) ?></div>
    <div class="col-md-4"><?= $form->field($model, 'is_active')->dropDownList([1 => 'Да', 0 => 'Нет'], ['class' => 'form-select']) ?></div>
</div>
<div class="d-flex gap-2 mt-4">
    <?= Html::submitButton($model->isNewRecord ? 'Создать' : 'Сохранить', ['class' => 'btn cc-btn cc-btn-primary']) ?>
    <?= Html::a('Отмена', ['index'], ['class' => 'btn cc-btn']) ?>
</div>
<?php ActiveForm::end(); ?>
<?php
$this->registerJs(
    'window.ccVolumeUnitIds = ' . Json::htmlEncode($volumeUnitIds) . ';',
    \yii\web\View::POS_HEAD,
);
