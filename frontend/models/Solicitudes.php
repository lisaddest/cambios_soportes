<?php

namespace frontend\models;

use Yii;
use yii\db\ActiveRecord;
use yii\db\Expression;

class Solicitudes extends ActiveRecord
{
    public $evidencia;

    public static function tableName()
    {
        return 'solicitudes';
    }

    public function rules()
    {
        return [
            [['estatus', 'ubicacion_comandancia', 'tipo', 'categoria', 'area'], 'integer'],
            [['tipo', 'contacto_nombre', 'contacto_telefono', 'departamento', 'subdireccion', 'ubicacion_comandancia', 'ubicacion_referencia', 'asunto', 'prioridad', 'reporte'], 'required'],

            [['ubicacion_referencia', 'reporte'], 'string'],
            [['contacto_nombre'], 'string', 'max' => 150],
            [['contacto_telefono'], 'string', 'max' => 10],
            [['subdireccion'], 'string', 'max' => 100],
            [['departamento'], 'string', 'max' => 100],
            [['asunto'], 'string', 'max' => 255],
            [['prioridad'], 'in', 'range' => ['Baja', 'Media', 'Alta', 'Crítica']], // puedes ajustar los valores
            [['token'], 'string', 'max' => 255],

            [['evidencia'], 'file', 'skipOnEmpty' => true, 'extensions' => 'png, jpg, jpeg, pdf, doc, docx'],

            [['created_at'], 'safe'],

            [['contacto_telefono'], 'match', 'pattern' => '/^[0-9\s\-\(\)]+$/', 'message' => 'Teléfono inválido.'],

            [['token'], 'unique'],

            [['tipo'], 'exist', 'targetClass' => CatTipos::class, 'targetAttribute' => 'id'],
            [['estatus'], 'exist', 'targetClass' => CatEstatus::class, 'targetAttribute' => 'id'],
            [['ubicacion_comandancia'], 'exist', 'targetClass' => CatComandancias::class, 'targetAttribute' => 'id'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'estatus' => 'Estado',
            'ubicacion_comandancia' => 'Comandancia',
            'tipo' => 'Tipo de servicio',
            'asunto' => 'Asunto',
            'prioridad' => 'Prioridad',
            'reporte' => 'Descripción detallada',
            'contacto_nombre' => 'Nombre del solicitante',
            'contacto_telefono' => 'Teléfono del solicitante',
            'ubicacion_referencia' => 'Ubicación / referencia',
            'departamento' => 'Departamento',
            'subdireccion' => 'Subdirección',
            'evidencia' => 'Evidencia',
            'created_at' => 'Fecha de creación',
            'token' => 'Token',
            'categoria' => 'Categoría',
            'area' => 'Área',
        ];
    }

    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            if ($this->isNewRecord) {
                $pendienteStatus = CatEstatus::findOne(['estatus' => 'pendiente']);
                if ($pendienteStatus) {
                    $this->estatus = $pendienteStatus->id;
                } else {
                    Yii::error("No se encontró el estatus 'pendiente' en cat_estatus.", __METHOD__);
                    return false;
                }

                $this->token = Yii::$app->security->generateRandomString(32);
                $this->created_at = new Expression('NOW()');
            }
            return true;
        }
        return false;
    }

    public function getEstatus0()
    {
        return $this->hasOne(CatEstatus::class, ['id' => 'estatus']);
    }

    public function getComandancia0()
    {
        return $this->hasOne(CatComandancias::class, ['id' => 'ubicacion_comandancia']);
    }

    public function getTipo0()
    {
        return $this->hasOne(CatTipos::class, ['id' => 'tipo']);
    }

    public function getComentarios()
    {
        return $this->hasMany(SolicitudesComentarios::class, ['solicitud' => 'id'])->orderBy(['created_at' => SORT_ASC]);
    }

    public function getEvidencias()
    {
        return $this->hasMany(SolicitudesEvidencias::class, ['solicitud' => 'id']);
    }

    public function getEvaluacion()
    {
        return $this->hasOne(Evaluaciones::class, ['solicitud' => 'id']);
    }

    public static function obtenerPorEstatus($estatus)
    {
        return self::find()->where(['estatus' => $estatus])->all();
    }

    public function getArea0()
    {
        return $this->hasOne(CatAreas::class, ['id' => 'area']);
    }

    public static function estadisticas()
    {
        $total = self::find()->count();
        $pendientes = self::find()->where([
            'estatus' => CatEstatus::find()->select('id')->where(['estatus' => 'pendiente'])
        ])->count();

        return [
            'total' => $total,
            'pendientes' => $pendientes,
        ];
    }
}
