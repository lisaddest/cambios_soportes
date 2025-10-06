<?php

namespace frontend\models;

use Yii;
use yii\db\ActiveRecord;

/**
 * @property int $id
 * @property string $comandancia
 * @property string $direccion
 * @property int $estatus
 *
 * @property Solicitudes[] $solicitudes
 */
class CatComandancias extends ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'cat_comandancias';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['comandancia', 'direccion'], 'required'],
            [['direccion'], 'string'],                     
            [['estatus'], 'integer'],
            ['estatus', 'default', 'value' => 1],          
            [['comandancia'], 'string', 'max' => 150],    
        ];
    }

    public static function listaActivas()
    {
        return self::find()
            ->where(['estatus' => 1])
            ->orderBy(['comandancia' => SORT_ASC])
            ->all();
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'comandancia' => 'Comandancia',
            'direccion' => 'Dirección',
            'estatus' => 'Estatus',
        ];
    }

    public function getSolicitudes()
    {
        return $this->hasMany(Solicitudes::class, ['ubicacion_comandancia' => 'id']);
    }
}
