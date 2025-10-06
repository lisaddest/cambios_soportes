<?php
use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var frontend\models\ReporteTablet $model */

$this->title = 'Reporte de Tableta #' . $model->id;
?>

<div class="container mt-4">
    <div class="card shadow-lg border-0 rounded-3">
        <div class="card-header bg-info text-white">
            <h5 class="mb-0"><i class="fas fa-tablet-alt me-2"></i> <?= Html::encode($this->title) ?></h5>
        </div>
        <div class="card-body">

            <?= DetailView::widget([
                'model' => $model,
                'attributes' => [
                    'id',
                    'usuario',
                    [
                        'attribute' => 'fecha',
                        'value' => Yii::$app->formatter->asDate($model->fecha, 'php:d/m/Y'),
                    ],
                    'area',
                    'reporte:ntext',
                    [
                        'attribute' => 'resultados_observaciones',
                        'format' => 'ntext',
                        'label' => 'Resultados / Observaciones',
                    ],
                ],
            ]) ?>

            <div class="d-flex justify-content-between mt-3">
                <?= Html::a('<i class="fas fa-arrow-left"></i> Regresar', ['index'], ['class' => 'btn btn-secondary']) ?>
                <div>
                    <?= Html::a('<i class="fas fa-edit"></i> Editar', ['update', 'id' => $model->id], ['class' => 'btn btn-warning']) ?>
                    <?= Html::a('<i class="fas fa-trash-alt"></i> Eliminar', ['delete', 'id' => $model->id], [
                        'class' => 'btn btn-danger',
                        'data' => [
                            'confirm' => '¿Seguro que deseas eliminar este reporte?',
                            'method' => 'post',
                        ],
                    ]) ?>
                </div>
            </div>

        </div>
    </div>
</div>
