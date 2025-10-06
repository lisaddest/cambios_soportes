<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;

/** @var yii\web\View $this */
/** @var frontend\models\Solicitudes $ticket */

$this->title = 'Editar Ticket';

$tipos = ArrayHelper::map(
    \frontend\models\CatTipos::find()->all(),
    'id',
    'tipo'
);

$comandancias = ArrayHelper::map(
    \frontend\models\CatComandancias::find()->all(),
    'id',
    'nombre'
);

$estatus = ArrayHelper::map(
    \frontend\models\CatEstatus::find()->all(),
    'id',
    'estatus'
);

$prioridades = [
    'Baja'    => 'Baja',
    'Media'   => 'Media',
    'Alta'    => 'Alta',
    'Urgente' => 'Urgente',
];
?>

<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header bg-warning text-dark">
                    <h4 class="mb-0">
                        <i class="fas fa-edit me-2"></i>
                        Editar Ticket
                    </h4>
                    <small>ID: <?= Html::encode($ticket->id) ?></small>
                </div>
                <div class="card-body">

                    <?php $form = ActiveForm::begin([
                    ]); ?>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <?= $form->field($ticket, 'contacto_nombre')
                                ->textInput(['maxlength' => true, 'class' => 'form-control'])
                                ->label('Nombre Completo *') ?>
                        </div>
                        <div class="col-md-6 mb-3">
                            <?= $form->field($ticket, 'contacto_telefono')
                                ->textInput(['maxlength' => true, 'class' => 'form-control'])
                                ->label('Teléfono') ?>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <?= $form->field($ticket, 'ubicacion_comandancia')
                                ->dropDownList($comandancias, [
                                    'prompt' => 'Seleccione comandancia',
                                    'class'  => 'form-select'
                                ])->label('Comandancia *') ?>
                        </div>
                        <div class="col-md-6 mb-3">
                            <?= $form->field($ticket, 'ubicacion_referencia')
                                ->textInput(['maxlength' => true, 'class' => 'form-control'])
                                ->label('Ubicación / Referencia') ?>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <?= $form->field($ticket, 'departamento')
                                ->textInput(['maxlength' => true, 'class' => 'form-control'])
                                ->label('Departamento') ?>
                        </div>
                        <div class="col-md-6 mb-3">
                            <?= $form->field($ticket, 'tipo')
                                ->dropDownList($tipos, [
                                    'prompt' => 'Seleccione tipo',
                                    'class'  => 'form-select'
                                ])->label('Tipo') ?>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <?= $form->field($ticket, 'prioridad')
                                ->dropDownList($prioridades, [
                                    'prompt' => 'Seleccione prioridad',
                                    'class'  => 'form-select'
                                ])->label('Prioridad') ?>
                        </div>
                        <div class="col-md-6 mb-3">
                            <?= $form->field($ticket, 'estatus')
                                ->dropDownList($estatus, [
                                    'prompt' => 'Seleccione estatus',
                                    'class'  => 'form-select'
                                ])->label('Estatus') ?>
                        </div>
                    </div>

                    <div class="mb-3">
                        <?= $form->field($ticket, 'asunto')
                            ->textInput(['maxlength' => true, 'class' => 'form-control'])
                            ->label('Asunto *') ?>
                    </div>

                    <div class="mb-3">
                        <?= $form->field($ticket, 'reporte')
                            ->textarea(['rows' => 6, 'class' => 'form-control'])
                            ->label('Descripción Detallada *') ?>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-save me-1"></i> Guardar Cambios
                        </button>
                        <a href="/admin/tickets/<?= Html::encode($ticket->id) ?>" class="btn btn-secondary">
                            <i class="fas fa-times me-1"></i> Cancelar
                        </a>
                        <a href="/admin/solicitudes" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-1"></i> Volver a la Lista
                        </a>
                    </div>

                    <?php ActiveForm::end(); ?>

                </div>
            </div>
        </div>
    </div>
</div>
