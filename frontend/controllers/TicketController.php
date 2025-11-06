<?php

namespace frontend\controllers;

use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\web\UploadedFile;

use frontend\models\Solicitudes;
use frontend\models\Evaluaciones;
use frontend\models\SolicitudesComentarios;
use frontend\models\SolicitudesEvidencias;
use frontend\models\CatComandancias;
use frontend\models\CatEstatus;
use frontend\models\CatAreas;
use frontend\models\CatTipos;

class TicketController extends Controller
{
    public function behaviors()
    {
        return [
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'delete' => ['POST'],
                    'update-status' => ['POST'],
                    'evaluar' => ['GET', 'POST']
                ],
            ],
        ];
    }

    public function actionIndex()
    {
        $filters = array_merge([
            'search' => '',
            'area' => 'todos',
            'estatus' => 'todos',
            'comandancia' => 'todos',
            'sort' => 'fecha'
        ], Yii::$app->request->get());

        $query = Solicitudes::find()->with(['estatus0', 'comandancia0', 'tipo0']);

        if (!empty($filters['search'])) {
            $query->andWhere([
                'or',
                ['like', 'reporte', $filters['search']],
                ['like', 'contacto_nombre', $filters['search']],
                ['like', 'contacto_telefono', $filters['search']],
            ]);
        }

        if ($filters['area'] !== 'todos') {
            $query->andWhere(['area' => $filters['area']]);
        }

        if ($filters['estatus'] !== 'todos') {
            $query->andWhere(['estatus' => $filters['estatus']]);
        }

        if ($filters['comandancia'] !== 'todos') {
            $query->andWhere(['ubicacion_comandancia' => $filters['comandancia']]);
        }

        switch ($filters['sort']) {
            case 'estatus':
                $query->orderBy(['estatus' => SORT_ASC]);
                break;
            case 'area':
                $query->orderBy(['area' => SORT_ASC]);
                break;
            case 'asunto':
                $query->orderBy(['reporte' => SORT_ASC]);
                break;
            default:
                $query->orderBy(['created_at' => SORT_DESC]);
                break;
        }

        $tickets = $query->all();
        $totalTickets = Solicitudes::find()->count();

        $comandancias = CatComandancias::find()
            ->select(['comandancia'])
            ->where(['estatus' => 1])
            ->orderBy(['comandancia' => SORT_ASC])
            ->indexBy('id')
            ->column();

        $estatusList = CatEstatus::getListaEstatus();
        $estatusColores = CatEstatus::getColores();

        return $this->render('tickets', [
            'tickets' => $tickets,
            'totalTickets' => $totalTickets,
            'filters' => $filters,
            'comandancias' => $comandancias,
            'estatusList' => $estatusList,
            'estatusColores' => $estatusColores
        ]);
    }

    public function actionView($id)
    {
        $ticket = Solicitudes::findOne($id);
        if (!$ticket) {
            throw new NotFoundHttpException("Ticket no encontrado.");
        }

        $evaluacion = Evaluaciones::find()->where(['solicitud' => $ticket->id])->one();
        $comentarios = SolicitudesComentarios::find()->where(['solicitud' => $ticket->id])->orderBy(['created_at' => SORT_ASC])->all();
        $evidencias = SolicitudesEvidencias::find()->where(['solicitud' => $ticket->id])->all();

        $areas = CatAreas::find()->where(['estatus' => 1])->all();
        $departamentos = [];
        foreach ($areas as $area) {
            $departamentos[$area->id] = [
                'name' => $area->area,
                'icon' => 'fas fa-building',
                'color' => '#007bff',
            ];
        }

        $catEstatus = CatEstatus::getListaEstatus();

        return $this->render('ticket-detalles', [
            'ticket' => $ticket,
            'evaluacion' => $evaluacion,
            'comentarios' => $comentarios,
            'evidencias' => $evidencias,
            'departamentos' => $departamentos,
            'catEstatus' => $catEstatus,
        ]);
    }


    public function actionCreate()
    {
        $ticket = new Solicitudes();

        $tipos = CatTipos::find()
            ->where(['in', 'tipo', ['Soporte', 'Mantenimiento', 'PCM']])
            ->orderBy(['tipo' => SORT_ASC])
            ->indexBy('id')
            ->column();

        $comandancias = CatComandancias::find()
            ->select(['comandancia'])
            ->where(['estatus' => 1])
            ->orderBy(['comandancia' => SORT_ASC])
            ->indexBy('id')
            ->column();

        $prioridades = [1 => 'Baja', 2 => 'Media', 3 => 'Alta', 4 => 'Urgente'];

        if ($ticket->load(Yii::$app->request->post())) {
            $ticket->evidencia = UploadedFile::getInstances($ticket, 'evidencia');

            if ($ticket->save()) {
                if (!empty($ticket->evidencia)) {
                    foreach ($ticket->evidencia as $file) {
                        $fileName = uniqid('evidencia_') . '.' . $file->extension;
                        $filePath = Yii::getAlias('@frontend/web/uploads/evidencias/') . $fileName;

                        if ($file->saveAs($filePath)) {
                            $evidencia = new SolicitudesEvidencias();
                            $evidencia->solicitud = $ticket->id;
                            $evidencia->img = $fileName;
                            $evidencia->created_at = date('Y-m-d H:i:s');
                            $evidencia->save(false);
                        }
                    }
                }

                Yii::$app->session->setFlash('success', 'Ticket creado correctamente.');
                return $this->redirect(['view', 'id' => $ticket->id]);
            }
        }

        return $this->render('ticket-create', [
            'model' => $ticket,
            'tipos' => $tipos,
            'comandancias' => $comandancias,
            'prioridades' => $prioridades,
        ]);
    }

    public function actionEdit($id)
    {
        $ticket = Solicitudes::findOne($id);
        if (!$ticket) {
            throw new NotFoundHttpException("Ticket no encontrado.");
        }

        if ($ticket->load(Yii::$app->request->post()) && $ticket->save()) {
            Yii::$app->session->setFlash('success', 'Ticket actualizado correctamente.');
            return $this->redirect(['view', 'id' => $ticket->id]);
        }

        return $this->render('ticket-edit', ['ticket' => $ticket]);
    }

    public function actionDelete($id)
    {
        $ticket = Solicitudes::findOne($id);
        if (!$ticket) {
            throw new NotFoundHttpException("Ticket no encontrado.");
        }

        Evaluaciones::deleteAll(['solicitud' => $id]);
        SolicitudesComentarios::deleteAll(['solicitud' => $id]);
        SolicitudesEvidencias::deleteAll(['solicitud' => $id]);

        $ticket->delete();

        Yii::$app->session->setFlash('success', 'Ticket eliminado correctamente.');
        return $this->redirect(['index']);
    }

    public function actionUpdateStatus()
    {
        $request = Yii::$app->request;
        $id = $request->post('ticket_id');
        $nuevoEstado = $request->post('nuevo_estado');

        $ticket = Solicitudes::findOne($id);
        if (!$ticket) {
            throw new NotFoundHttpException("Ticket no encontrado.");
        }

        $ticket->estatus = $nuevoEstado;
        if ($ticket->save()) {
            Yii::$app->session->setFlash('success', 'Estatus actualizado.');
        } else {
            Yii::$app->session->setFlash('error', 'No se pudo actualizar el estatus.');
        }

        return $this->redirect(['view', 'id' => $ticket->id]);
    }

    public function actionDashboard()
    {
        $filtro = Yii::$app->request->get();
        $query = Solicitudes::find();

        if (!empty($filtro['departamento']) && $filtro['departamento'] !== 'todos') {
            $query->andWhere(['departamento' => $filtro['departamento']]);
        }

        if (!empty($filtro['estatus']) && $filtro['estatus'] !== 'todos') {
            $query->andWhere(['estatus' => $filtro['estatus']]);
        }

        $ticketsRecientes = $query->orderBy(['created_at' => SORT_DESC])->limit(10)->all();
        $areas = CatAreas::find()->where(['estatus' => 1])->orderBy(['area' => SORT_ASC])->all();
        $departamentos = [];
        foreach ($areas as $area) {
            $departamentos[$area->id] = [
                'name' => $area->area,
                'icon' => 'fas fa-building',
                'color' => '#007bff',
            ];
        }

        $estatus = CatEstatus::find()->indexBy('id')->all();
        $totalTickets = Solicitudes::find()->count();
        $estadisticas = [
            'total'       => $totalTickets,
            'pendientes'  => Solicitudes::find()->where(['estatus' => 1])->count(),
            'atendidos'   => Solicitudes::find()->where(['estatus' => 2])->count(),
            'sinEvaluar'  => Evaluaciones::find()->where(['calificacion' => null])->count(),
            'evaluados'   => Evaluaciones::find()->where(['not', ['calificacion' => null]])->count(),
        ];

        return $this->render('dashboard', [
            'departamentos'    => $departamentos,
            'estatus'          => $estatus,
            'filtro'           => $filtro,
            'ticketsRecientes' => $ticketsRecientes,
            'totalTickets'     => $totalTickets,
            'estadisticas'     => $estadisticas,
        ]);
    }

    public function actionEvaluar($id)
    {
        $ticket = Solicitudes::findOne($id);
        if (!$ticket) {
            throw new NotFoundHttpException("Ticket no encontrado.");
        }

        $evaluacion = Evaluaciones::find()->where(['solicitud' => $ticket->id])->one();
        if (!$evaluacion) {
            $evaluacion = new Evaluaciones();
            $evaluacion->solicitud = $ticket->id;
        }

        if ($evaluacion->load(Yii::$app->request->post()) && $evaluacion->save()) {
            Yii::$app->session->setFlash('success', 'Evaluación guardada correctamente.');
            return $this->redirect(['dashboard']);
        }

        return $this->render('ticket-evaluar', [
            'ticket' => $ticket,
            'evaluacion' => $evaluacion,
        ]);
    }

    public function actionEstadisticas()
    {
        return $this->render('estadisticas');
    }

    public function actionActividades()
    {
        return $this->render('actividades');
    }

    public function actionTablets()
    {
        return $this->render('tablets');
    }

    public function actionSolicitudes()
    {
        return $this->render('solicitudes');
    }
}
