<?php

namespace frontend\models;

use Yii;
use yii\db\ActiveRecord;

class ReporteTablet extends ActiveRecord
{
    public static function tableName()
    {
        return 'reporte_tabletas';
    }

    public function rules()
    {
        return [
            [['usuario', 'fecha', 'area', 'reporte', 'resultados_observaciones'], 'required'],
            [['reporte', 'resultados_observaciones'], 'string'],
            [['fecha'], 'date', 'format' => 'php:Y-m-d'],
            [['usuario', 'area'], 'string', 'max' => 255],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'usuario' => 'Usuario responsable',
            'fecha' => 'Fecha del reporte',
            'area' => 'Área o departamento',
            'reporte' => 'Descripción del reporte',
            'resultados_observaciones' => 'Resultados / Observaciones',
        ];
    }
}
