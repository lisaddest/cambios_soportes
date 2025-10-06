<?php

namespace frontend\models;

use Yii;

class SolicitudesEvidencias extends \yii\db\ActiveRecord
{
    public static function tableName()
    {
        return 'solicitudes_evidencias';
    }

    public function rules()
    {
        return [
            [['solicitud', 'img'], 'required'],
            [['solicitud'], 'integer'],
            [['img'], 'string', 'max' => 255],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'solicitud' => 'Solicitud',
            'img' => 'Imagen',
        ];
    }

    public function getSolicitud0()
    {
        return $this->hasOne(Solicitudes::class, ['id' => 'solicitud']);
    }
}
