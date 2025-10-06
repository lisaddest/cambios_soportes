<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

?>

<div class="container-fluid py-4">
    <div class="card mb-4">
        <div class="card-header bg-success text-white">
            <h5 class="mb-0">
                <i class="fas fa-plus-circle me-2"></i>
                Reporte de Actividades Semanal
            </h5>
        </div>
        <div class="card-body">
            <?php $form = ActiveForm::begin([
                'action' => ['/admin/activities'],
                'method' => 'post',
            ]); ?>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <?= $form->field($model, 'fecha')->input('date')->label('Fecha *') ?>
                </div>
                <div class="col-md-6 mb-3">
                    <?= $form->field($model, 'area')->dropDownList([
                        'desarrollo_tecnologico' => 'Desarrollo Tecnológico',
                        'sistemas' => 'Sistemas',
                        'mantenimiento' => 'Mantenimiento',
                        'pcm' => 'PCM',
                    ], ['prompt' => 'Selecciona el área'])->label('Área *') ?>
                </div>
            </div>

            <?= $form->field($model, 'reporte')->textarea([
                'rows' => 4,
                'placeholder' => 'Describe las actividades realizadas durante la semana...'
            ])->label('Reporte *') ?>

            <?= $form->field($model, 'resultados')->textarea([
                'rows' => 4,
                'placeholder' => 'Describe los resultados obtenidos y observaciones importantes...'
            ])->label('Resultados y observaciones *') ?>

            <div class="form-group">
                <?= Html::submitButton('<i class="fas fa-save me-1"></i> Guardar Reporte', ['class' => 'btn btn-success']) ?>
            </div>

            <?php ActiveForm::end(); ?>
        </div>
    </div>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="fas fa-list me-2"></i>
                Reportes de Actividades
            </h5>
            <?= Html::a('<i class="fas fa-file-excel me-1"></i> Descargar Excel', ['/admin/activities/download-excel'], ['class' => 'btn btn-success btn-sm']) ?>
        </div>
        <div class="card-body">
            <?php if (empty($reportes)): ?>
                <p class="text-muted text-center py-4">No hay reportes de actividades registrados</p>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Fecha</th>
                                <th>Área</th>
                                <th>Reporte</th>
                                <th>Resultados y observaciones</th>
                                <th>Fecha Creación</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($reportes as $reporte): ?>
                                <tr>
                                    <td><?= Yii::$app->formatter->asDate($reporte['fecha'], 'php:d/m/Y') ?></td>
                                    <td>
                                        <span class="badge bg-primary">
                                            <?= ucfirst(str_replace('_', ' ', $reporte['area'])) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div style="max-width: 300px;">
                                            <?= Html::encode(mb_strimwidth($reporte['reporte'], 0, 100, '...')) ?>
                                        </div>
                                    </td>
                                    <td>
                                        <div style="max-width: 300px;">
                                            <?= Html::encode(mb_strimwidth($reporte['resultados'], 0, 100, '...')) ?>
                                        </div>
                                    </td>
                                    <td><?= Yii::$app->formatter->asDatetime($reporte['created_at'], 'php:d/m/Y H:i') ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
document.getElementById('activities-fecha').valueAsDate = new Date();
</script>
