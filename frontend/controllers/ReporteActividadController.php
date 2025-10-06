<?php

namespace frontend\controllers;

use Yii;
use frontend\models\ReporteActividad;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

class ReporteActividadController extends Controller
{
    public function behaviors()
    {
        return [
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'delete' => ['POST'],
                ],
            ],
        ];
    }


    public function actionIndex()
    {
        $actividades = ReporteActividad::find()
            ->orderBy(['fecha' => SORT_DESC])
            ->all();

        return $this->render('index', [
            'actividades' => $actividades,
        ]);
    }

    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    public function actionCreate()
    {
        $model = new ReporteActividad();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Actividad registrada correctamente.');
            return $this->redirect(['index']);
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Actividad actualizada correctamente.');
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    public function actionDelete($id)
    {
        $this->findModel($id)->delete();
        Yii::$app->session->setFlash('info', 'Actividad eliminada correctamente.');

        return $this->redirect(['index']);
    }

    protected function findModel($id)
    {
        if (($model = ReporteActividad::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('La actividad solicitada no existe.');
    }
}
