<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var frontend\models\ReporteActividad $model */

$this->title = 'Nueva Actividad Semanal';
?>
<div class="container mt-4">
    <div class="card shadow-lg border-0 rounded-3">
        <div class="card-header bg-success text-white">
            <h5 class="mb-0"><i class="fas fa-plus me-2"></i> <?= Html::encode($this->title) ?></h5>
        </div>
        <div class="card-body">
            <?php $form = ActiveForm::begin(); ?>

            <div class="mb-3">
                <?= $form->field($model, 'fecha')->input('date', ['class' => 'form-control']) ?>
            </div>
            <div class="mb-3">
                <?= $form->field($model, 'solicitudes')->input('number', [
                    'class' => 'form-control',
                    'min' => 0,
                ]) ?>
            </div>
            <div class="mb-3">
                <?= $form->field($model, 'pendientes')->input('number', [
                    'class' => 'form-control',
                    'min' => 0,
                ]) ?>
            </div>
            <div class="mb-3">
                <?= $form->field($model, 'criticos')->input('number', [
                    'class' => 'form-control',
                    'min' => 0,
                ]) ?>
            </div>
            <div class="mb-3">
                <?= $form->field($model, 'comentario')->textarea([
                    'rows' => 4,
                    'class' => 'form-control',
                    'placeholder' => 'Describe los avances, dificultades o logros de la semana...',
                ]) ?>
            </div>
            <div class="d-flex justify-content-between">
                <?= Html::a('<i class="fas fa-arrow-left"></i> Cancelar', ['index'], ['class' => 'btn btn-secondary']) ?>
                <?= Html::submitButton('<i class="fas fa-save"></i> Guardar', ['class' => 'btn btn-success']) ?>
            </div>

            <?php ActiveForm::end(); ?>
        </div>
    </div>
</div>
