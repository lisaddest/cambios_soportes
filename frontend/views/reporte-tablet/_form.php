<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var frontend\models\ReporteTablet $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="reporte-tablet-form container mt-4">
    <div class="card shadow-lg border-0 rounded-3">
        <div class="card-body p-4">
            <?php $form = ActiveForm::begin(); ?>

            <?= $form->field($model, 'usuario')->textInput(['maxlength' => true]) ?>

            <?= $form->field($model, 'fecha')->input('date') ?>

            <?= $form->field($model, 'area')->textInput(['maxlength' => true]) ?>

            <?= $form->field($model, 'reporte')->textarea(['rows' => 4]) ?>

            <?= $form->field($model, 'resultados_observaciones')->textarea(['rows' => 4]) ?>

            <div class="form-group mt-3 d-flex justify-content-between">
                <?= Html::a('<i class="fas fa-arrow-left"></i> Cancelar', ['index'], ['class' => 'btn btn-secondary']) ?>
                <?= Html::submitButton(
                    $model->isNewRecord ? '<i class="fas fa-save"></i> Guardar' : '<i class="fas fa-save"></i> Actualizar',
                    ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-warning']
                ) ?>
            </div>

            <?php ActiveForm::end(); ?>
        </div>
    </div>
</div>
