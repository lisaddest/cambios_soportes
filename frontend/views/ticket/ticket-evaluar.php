<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var frontend\models\Evaluaciones $evaluacion */
/** @var frontend\models\Solicitudes $ticket */

$this->title = 'Evaluar Ticket #' . $ticket->id;
?>

<div class="container mt-4">
    <div class="card shadow-lg border-0 rounded-3">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0"><i class="fas fa-star me-2"></i> Evaluación del Ticket</h5>
        </div>
        <div class="card-body">
            <p class="text-muted">
                Estás evaluando el ticket <strong>#<?= Html::encode($ticket->id) ?></strong> - 
                <em><?= Html::encode($ticket->asunto) ?></em>
            </p>

            <?php $form = ActiveForm::begin(); ?>
            
            <div class="mb-3">
                <?= $form->field($evaluacion, 'valor')->dropDownList([
                    1 => '1 - Muy malo',
                    2 => '2 - Malo',
                    3 => '3 - Regular',
                    4 => '4 - Bueno',
                    5 => '5 - Excelente',
                ], ['prompt' => 'Selecciona una calificación', 'class' => 'form-select']) ?>
            </div>
            <div class="mb-3">
                <?= $form->field($evaluacion, 'comentarios')->textarea([
                    'rows' => 4,
                    'class' => 'form-control',
                    'placeholder' => 'Escribe tus comentarios sobre la atención o el resultado...',
                ]) ?>
            </div>
            <div class="mb-3">
                <div class="form-check">
                    <?= $form->field($evaluacion, 'resuelto', [
                        'template' => '{input} {label}{error}',
                        'options' => ['class' => 'form-check']
                    ])->checkbox([
                        'class' => 'form-check-input',
                        'uncheck' => 0,
                        'value' => 1,
                    ]) ?>
                </div>
            </div>
            <div class="d-flex justify-content-between">
                <?= Html::a('<i class="fas fa-arrow-left"></i> Volver a la Lista', 
                    ['ticket/detalles', 'id' => $ticket->id],  
                    ['class' => 'btn btn-secondary']) ?>

                <?= Html::submitButton('<i class="fas fa-save"></i> Guardar Evaluación', [
                    'class' => 'btn btn-success'
                ]) ?>
            </div>

            <?php ActiveForm::end(); ?>
        </div>
    </div>
</div>
