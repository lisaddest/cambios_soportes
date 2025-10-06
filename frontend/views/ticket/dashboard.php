<?php
use yii\helpers\Html;
use yii\widgets\DetailView;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var frontend\models\Solicitudes $model */
/** @var frontend\models\SolicitudesEvidencias $modelEvidencia */

$this->title = 'Detalles del Ticket #' . $model->id;
?>

<div class="container mt-4">
    <h2 class="mb-4"><i class="fas fa-ticket-alt me-2"></i> <?= Html::encode($this->title) ?></h2>

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <?= DetailView::widget([
                'model' => $model,
                'attributes' => [
                    'id',
                    'nombre',
                    'email:email',
                    'telefono',
                    [
                        'attribute' => 'id_comandancia',
                        'value' => $model->comandancia ? $model->comandancia->nombre : 'Sin especificar'
                    ],
                    [
                        'attribute' => 'id_area',
                        'value' => $model->area ? $model->area->nombre : 'Sin especificar'
                    ],
                    [
                        'attribute' => 'departamento',
                        'value' => !empty($model->departamento) ? $model->departamento : 'Sin especificar'
                    ],
                    [
                        'attribute' => 'prioridad',
                        'format' => 'html',
                        'value' => function ($model) {
                            $color = 'secondary';
                            switch (strtolower($model->prioridad)) {
                                case 'baja':
                                    $color = 'success';
                                    break;
                                case 'media':
                                    $color = 'warning';
                                    break;
                                case 'alta':
                                    $color = 'danger';
                                    break;
                                case 'urgente':
                                    $color = 'dark';
                                    break;
                            }
                            return '<span class="badge bg-' . $color . '">' . ucfirst($model->prioridad) . '</span>';
                        }
                    ],
                    [
                        'attribute' => 'estatus',
                        'value' => $model->estatus0 ? $model->estatus0->estatus : 'Sin especificar'
                    ],
                    'asunto',
                    'descripcion:ntext',
                    [
                        'attribute' => 'created_at',
                        'label' => 'Fecha de creación',
                        'value' => Yii::$app->formatter->asDatetime($model->created_at, 'php:d/m/Y H:i')
                    ],
                ],
            ]) ?>
        </div>
    </div>

    <?php if (!empty($model->evidencias)): ?>
        <div class="mb-4">
            <h4><i class="fas fa-images me-2"></i> Evidencias</h4>
            <div class="row">
                <?php foreach ($model->evidencias as $evidencia): ?>
                    <div class="col-md-3 mb-3">
                        <a href="<?= Yii::getAlias('@web/uploads/' . $evidencia->img) ?>" target="_blank">
                            <img src="<?= Yii::getAlias('@web/uploads/' . $evidencia->img) ?>" class="img-fluid rounded shadow-sm" alt="Evidencia">
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm">
        <div class="card-body">
            <h5 class="mb-3"><i class="fas fa-upload me-2"></i> Subir nueva evidencia</h5>
            <?php $form = ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data']]); ?>
                <?= $form->field($modelEvidencia, 'img')->fileInput(['class' => 'form-control']) ?>
                <div class="form-group mt-3">
                    <?= Html::submitButton('Guardar', ['class' => 'btn btn-success']) ?>
                    <?= Html::a('Regresar', ['ticket/index'], ['class' => 'btn btn-secondary']) ?>
                </div>
            <?php ActiveForm::end(); ?>
        </div>
    </div>
</div>
