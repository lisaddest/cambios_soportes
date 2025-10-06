<?php

namespace frontend\models;

use Yii;
use yii\db\ActiveRecord;

class ReporteActividad extends ActiveRecord
{
    public static function tableName()
    {
        return 'reporte_actividades';
    }

    public function rules()
    {
        return [
            [['fecha', 'solicitudes', 'comentario'], 'required'],
            [['fecha'], 'date', 'format' => 'php:Y-m-d'],
            [['solicitudes'], 'integer', 'min' => 0],
            [['comentario'], 'string'],
            [['created_at'], 'safe'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'fecha' => 'Semana / Fecha',
            'solicitudes' => 'Solicitudes atendidas',
            'comentario' => 'Comentarios de la actividad',
            'created_at' => 'Registrado el',
        ];
    }
}
