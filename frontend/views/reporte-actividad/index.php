<?php
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var frontend\models\ReporteActividad[] $actividades */

$this->title = 'Actividades Semanales';
?>
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2><i class="fas fa-tasks me-2"></i> <?= Html::encode($this->title) ?></h2>
        <?= Html::a('<i class="fas fa-plus"></i> Nueva Actividad', ['create'], ['class' => 'btn btn-success']) ?>
    </div>

    <?php if (!empty($actividades)): ?>
        <div class="card shadow-sm">
            <div class="card-body p-0">
                <table class="table table-striped mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Fecha</th>
                            <th>Solicitudes</th>
                            <th>Comentario</th>
                            <th style="width: 150px;">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($actividades as $actividad): ?>
                            <tr>
                                <td><?= Html::encode($actividad->id) ?></td>
                                <td><?= Yii::$app->formatter->asDate($actividad->fecha, 'php:d/m/Y') ?></td>
                                <td><?= Html::encode($actividad->solicitudes) ?></td>
                                <td><?= Html::encode($actividad->comentario) ?></td>
                                <td>
                                    <?= Html::a('<i class="fas fa-eye"></i>', ['view', 'id' => $actividad->id], [
                                        'class' => 'btn btn-sm btn-primary',
                                        'title' => 'Ver',
                                    ]) ?>
                                    <?= Html::a('<i class="fas fa-edit"></i>', ['update', 'id' => $actividad->id], [
                                        'class' => 'btn btn-sm btn-warning',
                                        'title' => 'Editar',
                                    ]) ?>
                                    <?= Html::a('<i class="fas fa-trash"></i>', ['delete', 'id' => $actividad->id], [
                                        'class' => 'btn btn-sm btn-danger',
                                        'title' => 'Eliminar',
                                        'data' => [
                                            'confirm' => '¿Estás seguro de eliminar esta actividad?',
                                            'method' => 'post',
                                        ],
                                    ]) ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php else: ?>
        <div class="alert alert-info">
            <i class="fas fa-info-circle me-2"></i> No hay actividades registradas todavía.
        </div>
    <?php endif; ?>
</div>
