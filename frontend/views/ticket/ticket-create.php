<?php

use yii\helpers\Html;
use yii\bootstrap5\ActiveForm;

/** @var yii\web\View $this */
/** @var frontend\models\Solicitudes $model */
/** @var yii\widgets\ActiveForm $form */
/** @var array $tipos */
/** @var array $comandancias */

?>

<div class="solicitudes-form">

    <?php $form = ActiveForm::begin([
        'options' => ['enctype' => 'multipart/form-data'] // importante para subir archivos
    ]); ?>

    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'tipo')->dropDownList($tipos, ['prompt' => 'Seleccione tipo de ticket']) ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'prioridad')->dropDownList([
                'Baja' => 'Baja',
                'Media' => 'Media',
                'Alta' => 'Alta',
                'Urgente' => 'Urgente',
            ], ['prompt' => 'Seleccione prioridad']) ?>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'contacto_nombre')->textInput(['maxlength' => true]) ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'contacto_telefono')->textInput(['maxlength' => true]) ?>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'subdireccion')->textInput(['maxlength' => true]) ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'departamento')->textInput(['maxlength' => true]) ?>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'ubicacion_comandancia')->dropDownList($comandancias, ['prompt' => 'Seleccione comandancia']) ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'ubicacion_referencia')->textInput(['maxlength' => true]) ?>
        </div>
    </div>

    <?= $form->field($model, 'asunto')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'reporte')->textarea(['rows' => 6]) ?>

    <?= $form->field($model, 'evidencia')->fileInput() ?>

    <div class="form-group">
        <?= Html::submitButton('Guardar', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
