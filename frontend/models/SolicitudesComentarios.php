<?php

namespace frontend\models;

use Yii;
use yii\db\ActiveRecord;
use yii\db\Expression;

class SolicitudesComentarios extends ActiveRecord
{
    public static function tableName()
    {
        return 'solicitudes_comentarios';
    }

    public function rules()
    {
        return [
            [['solicitud', 'comentario'], 'required'],
            [['solicitud', 'created_by'], 'integer'],
            [['comentario'], 'string'],
            [['created_at'], 'safe'],
            [['solicitud'], 'exist', 'targetClass' => Solicitudes::class, 'targetAttribute' => 'id'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'solicitud' => 'Solicitud',
            'comentario' => 'Comentario',
            'created_at' => 'Fecha de creación',
            'created_by' => 'Creado por',
        ];
    }

    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            if ($this->isNewRecord) {
                $this->created_at = new Expression('NOW()');

                if (Yii::$app->has('user') && !Yii::$app->user->isGuest) {
                    $this->created_by = Yii::$app->user->id;
                }
            }
            return true;
        }
        return false;
    }

    public function getSolicitud0()
    {
        return $this->hasOne(Solicitudes::class, ['id' => 'solicitud']);
    }

    public function getUsuarioCreador()
    {
        return $this->hasOne(\common\models\User::class, ['id' => 'created_by']);
    }

    public function getCreatedBy()
    {
        return $this->hasOne(User::class, ['id' => 'created_by']);
    }
}
