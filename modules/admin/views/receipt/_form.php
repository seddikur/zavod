<?php

declare(strict_types=1);

/** @var app\models\inventory\Receipt $model */
/** @var app\models\inventory\ReceiptItem[] $itemRows */
/** @var array<int, string> $materials */
/** @var array<int, string> $units */
/** @var array<int, string> $suppliers */
/** @var array<int, string> $warehouses */

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

$itemErrors = [];
foreach ($itemRows as $i => $row) {
    foreach ($row->getErrors() as $attrErrors) {
        foreach ($attrErrors as $error) {
            $itemErrors[] = 'Строка ' . ($i + 1) . ': ' . $error;
        }
    }
}
?>
<?php $form = ActiveForm::begin(require Yii::getAlias('@app/modules/admin/views/_partials/cc-form-config.php')); ?>

<?= $form->errorSummary($model, ['class' => 'alert alert-danger']) ?>
<?php if ($itemErrors !== []): ?>
    <div class="alert alert-danger">
        <ul class="mb-0">
            <?php foreach ($itemErrors as $error): ?>
                <li><?= Html::encode($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<div class="row g-3">
    <div class="col-md-3"><?= $form->field($model, 'doc_number')->textInput() ?></div>
    <div class="col-md-3"><?= $form->field($model, 'doc_date')->input('date') ?></div>
    <div class="col-md-3"><?= $form->field($model, 'supplier_id')->dropDownList($suppliers, ['class' => 'form-select', 'prompt' => '— выберите поставщика —']) ?></div>
    <div class="col-md-3"><?= $form->field($model, 'warehouse_id')->dropDownList($warehouses, ['class' => 'form-select', 'prompt' => '— выберите склад —']) ?></div>
</div>

<h3 class="h6 mt-4">Строки</h3>
<p class="text-muted small">Количество вводится в выбранной единице. В остатки записывается масса в кг.</p>
<table class="table table-sm">
    <thead><tr><th>Материал</th><th>Кол-во</th><th>Ед.</th><th>Цена/кг</th></tr></thead>
    <tbody>
    <?php foreach ($itemRows as $i => $row): ?>
        <tr>
            <td>
                <?= Html::activeDropDownList($row, 'material_id', $materials, [
                    'class' => 'form-select' . ($row->hasErrors('material_id') ? ' is-invalid' : ''),
                    'name' => "ReceiptItem[$i][material_id]",
                    'prompt' => '— выберите материал —',
                ]) ?>
                <?php if ($row->hasErrors('material_id')): ?>
                    <div class="invalid-feedback d-block"><?= Html::encode($row->getFirstError('material_id')) ?></div>
                <?php endif; ?>
            </td>
            <td>
                <?= Html::activeTextInput($row, 'quantity', [
                    'class' => 'form-control' . ($row->hasErrors('quantity') ? ' is-invalid' : ''),
                    'name' => "ReceiptItem[$i][quantity]",
                    'step' => '0.01',
                    'inputmode' => 'decimal',
                ]) ?>
                <?php if ($row->hasErrors('quantity')): ?>
                    <div class="invalid-feedback d-block"><?= Html::encode($row->getFirstError('quantity')) ?></div>
                <?php endif; ?>
            </td>
            <td>
                <?= Html::activeDropDownList($row, 'unit_id', $units, [
                    'class' => 'form-select' . ($row->hasErrors('unit_id') ? ' is-invalid' : ''),
                    'name' => "ReceiptItem[$i][unit_id]",
                ]) ?>
            </td>
            <td>
                <?= Html::activeTextInput($row, 'price', [
                    'class' => 'form-control' . ($row->hasErrors('price') ? ' is-invalid' : ''),
                    'name' => "ReceiptItem[$i][price]",
                    'step' => '0.01',
                    'inputmode' => 'decimal',
                    'placeholder' => '0.00',
                ]) ?>
                <?php if ($row->hasErrors('price')): ?>
                    <div class="invalid-feedback d-block"><?= Html::encode($row->getFirstError('price')) ?></div>
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<div class="d-flex gap-2">
    <?= Html::submitButton($model->isNewRecord ? 'Создать' : 'Сохранить', ['class' => 'btn cc-btn cc-btn-primary']) ?>
    <?= Html::a('Отмена', ['index'], ['class' => 'btn cc-btn']) ?>
</div>

<?php ActiveForm::end(); ?>
