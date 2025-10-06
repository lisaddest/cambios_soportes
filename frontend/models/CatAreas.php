<?php

namespace frontend\models;

use Yii;

/**
 * @property int $id
 * @property string $area
 * @property int $estatus
 * @property int|null $tipo
 *
 * @property CatTipos $tipoRelacion
 */
class CatAreas extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'cat_areas';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['area'], 'required'],                 
            [['estatus', 'tipo'], 'integer'],           
            ['estatus', 'default', 'value' => 1],     
            ['tipo', 'default', 'value' => null],     
            ['estatus', 'in', 'range' => [0, 1]],     
            [['area'], 'string', 'max' => 100],        
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'area' => 'Área',
            'estatus' => 'Estatus',
            'tipo' => 'Tipo de Ticket',
        ];
    }

    public function getTipoRelacion()
    {
        return $this->hasOne(CatTipos::class, ['id' => 'tipo']);
    }
}
