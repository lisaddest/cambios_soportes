<?php

use yii\helpers\Html;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Reportes de Tabletas';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="reporte-tablet-index container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h4 mb-0"><?= Html::encode($this->title) ?></h1>
        <?= Html::a('Nuevo Reporte', ['create'], ['class' => 'btn btn-success']) ?>
    </div>

    <div class="card shadow-sm rounded-3">
        <div class="card-body p-3">
            <?= GridView::widget([
                'dataProvider' => $dataProvider,
                'tableOptions' => ['class' => 'table table-bordered table-striped table-hover align-middle'],
                'columns' => [
                    ['class' => 'yii\grid\SerialColumn'],

                    'id',
                    'usuario',
                    'fecha',
                    'area',
                    'reporte',
                    [
                        'attribute' => 'resultados_observaciones',
                        'label' => 'Resultados / Observaciones',
                        'value' => function ($model) {
                            return \yii\helpers\StringHelper::truncate($model->resultados_observaciones, 50);
                        }
                    ],

                    [
                        'class' => 'yii\grid\ActionColumn',
                        'header' => 'Acciones',
                        'template' => '{view} {update} {delete}',
                        'contentOptions' => ['class' => 'text-center'],
                        'buttons' => [
                            'view' => function ($url, $model) {
                                return Html::a('<i class="fas fa-eye"></i>', $url, [
                                    'class' => 'btn btn-sm btn-primary',
                                    'title' => 'Ver Detalles'
                                ]);
                            },
                            'update' => function ($url, $model) {
                                return Html::a('<i class="fas fa-edit"></i>', $url, [
                                    'class' => 'btn btn-sm btn-warning',
                                    'title' => 'Editar'
                                ]);
                            },
                            'delete' => function ($url, $model) {
                                return Html::a('<i class="fas fa-trash"></i>', $url, [
                                    'class' => 'btn btn-sm btn-danger',
                                    'title' => 'Eliminar',
                                    'data-confirm' => '¿Estás seguro de eliminar este reporte?',
                                    'data-method' => 'post',
                                ]);
                            },
                        ]
                    ],
                ],
            ]); ?>
        </div>
    </div>
</div>
