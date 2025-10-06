<?php

namespace frontend\models;

use Yii;
use yii\db\ActiveRecord;

class CatEstatus extends ActiveRecord
{
    public static function tableName()
    {
        return 'cat_estatus';
    }

    public function rules()
    {
        return [
            [['estatus', 'color'], 'required'],
            [['estatus'], 'string', 'max' => 100],
            [['color'], 'string', 'max' => 10],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'estatus' => 'Estatus',
            'color' => 'Color',
        ];
    }

    public static function getColores()
    {
        return self::find()
            ->select(['color'])
            ->distinct()
            ->orderBy(['color' => SORT_ASC])
            ->column();
    }

    public static function getListaEstatus()
    {
        return self::find()
            ->select(['estatus'])
            ->indexBy('id')
            ->column();
    }
}
