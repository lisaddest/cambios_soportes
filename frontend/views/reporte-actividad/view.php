<?php
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var frontend\models\ReporteActividad $model */

$this->title = 'Detalle de Actividad Semanal';
?>
<div class="container mt-4">
    <div class="card shadow-lg border-0 rounded-3">
        <div class="card-header bg-info text-white">
            <h5 class="mb-0"><i class="fas fa-file-alt me-2"></i> <?= Html::encode($this->title) ?></h5>
        </div>
        <div class="card-body">

            <div class="row mb-3">
                <div class="col-md-6">
                    <p><strong>Fecha de la semana:</strong> <?= Html::encode($model->fecha) ?></p>
                    <p><strong>Solicitudes atendidas:</strong> <?= Html::encode($model->solicitudes) ?></p>
                    <p><strong>Solicitudes pendientes:</strong> <?= Html::encode($model->pendientes) ?></p>
                </div>
                <div class="col-md-6">
                    <p><strong>Tickets críticos:</strong> <?= Html::encode($model->criticos) ?></p>
                    <p><strong>Comentario general:</strong></p>
                    <p class="border p-2 bg-light"><?= nl2br(Html::encode($model->comentario)) ?></p>
                </div>
            </div>

            <div class="d-flex justify-content-between mt-4">
                <?= Html::a('<i class="fas fa-arrow-left"></i> Regresar', ['index'], ['class' => 'btn btn-secondary']) ?>
                <div>
                    <?= Html::a('<i class="fas fa-edit"></i> Editar', ['update', 'id' => $model->id], ['class' => 'btn btn-primary me-2']) ?>
                    <?= Html::a('<i class="fas fa-trash"></i> Eliminar', ['delete', 'id' => $model->id], [
                        'class' => 'btn btn-danger',
                        'data' => [
                            'confirm' => '¿Estás seguro de eliminar este reporte?',
                            'method' => 'post',
                        ],
                    ]) ?>
                </div>
            </div>

        </div>
    </div>
</div>
