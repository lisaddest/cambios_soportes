<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var frontend\models\ReporteTablet $model */

$this->title = 'Editar Reporte de Tableta #' . $model->id;
?>
<div class="reporte-tablet-update container mt-4">
    <h1 class="h4 mb-3"><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>
</div>
