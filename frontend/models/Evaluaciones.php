<?php

namespace frontend\models;

use Yii;

class Evaluaciones extends \yii\db\ActiveRecord
{
    public static function tableName()
    {
        return 'evaluaciones';
    }

    public function rules()
    {
        return [
             [['solicitud', 'valor'], 'required'], 
            [['solicitud', 'valor'], 'integer'],
            [['valor'], 'in', 'range' => [1,2,3,4,5]], 
            [['resuelto'], 'boolean'], 
            [['resuelto'], 'default', 'value' => 0],
            [['comentarios'], 'string'],
            [['created_at'], 'safe'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'solicitud' => 'Ticket',
            'comentarios' => 'Comentarios',
            'valor' => 'Valoración',
            'resuelto' => '¿Resuelto?',
            'created_at' => 'Fecha de creación',
        ];
    }

    public function getSolicitud0()
    {
        return $this->hasOne(Solicitudes::class, ['id' => 'solicitud']);
    }
}
