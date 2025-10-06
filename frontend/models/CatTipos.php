<?php

namespace frontend\models;

use Yii;
use yii\db\ActiveRecord;

class CatTipos extends ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'cat_tipos';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['tipo'], 'required'],
            [['tipo'], 'string', 'max' => 20],
            [['color'], 'string', 'max' => 10],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'tipo' => 'Tipo de Ticket',
            'color' => 'Color Representativo',
        ];
    }
    
    public function getSolicitudes()
    {
        return $this->hasMany(Solicitudes::class, ['tipo' => 'id']);
    }

    public static function getListaTipos()
    {
        return self::find()
            ->select(['tipo'])
            ->indexBy('id')
            ->column();
    }
}
