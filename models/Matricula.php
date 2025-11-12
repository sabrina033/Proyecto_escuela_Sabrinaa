<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "matricula".
 *
 * @property int $idestudiante
 * @property int $idmateria
 * @property string|null $fecha
 *
 * @property Calificacion[] $calificacions
 * @property Estudiante $idestudiante0
 * @property Materia $idmateria0
 */
class Matricula extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'matricula';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['fecha'], 'default', 'value' => null],
            [['idestudiante', 'idmateria'], 'required'],
            [['idestudiante', 'idmateria'], 'integer'],
            [['fecha'], 'safe'],
            [['idestudiante', 'idmateria'], 'unique', 'targetAttribute' => ['idestudiante', 'idmateria']],
            [['idestudiante'], 'exist', 'skipOnError' => true, 'targetClass' => Estudiante::class, 'targetAttribute' => ['idestudiante' => 'idestudiante']],
            [['idmateria'], 'exist', 'skipOnError' => true, 'targetClass' => Materia::class, 'targetAttribute' => ['idmateria' => 'idmateria']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'idestudiante' => Yii::t('app', 'Idestudiante'),
            'idmateria' => Yii::t('app', 'Idmateria'),
            'fecha' => Yii::t('app', 'Fecha'),
        ];
    }

    /**
     * Gets query for [[Calificacions]].
     *
     * @return \yii\db\ActiveQuery|CalificacionQuery
     */
    public function getCalificacions()
    {
        return $this->hasMany(Calificacion::class, ['idestudiante' => 'idestudiante', 'idmateria' => 'idmateria']);
    }

    /**
     * Gets query for [[Idestudiante0]].
     *
     * @return \yii\db\ActiveQuery|EstudianteQuery
     */
    public function getIdestudiante0()
    {
        return $this->hasOne(Estudiante::class, ['idestudiante' => 'idestudiante']);
    }

    /**
     * Gets query for [[Idmateria0]].
     *
     * @return \yii\db\ActiveQuery|MateriaQuery
     */
    public function getIdmateria0()
    {
        return $this->hasOne(Materia::class, ['idmateria' => 'idmateria']);
    }

    /**
     * {@inheritdoc}
     * @return MatriculaQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new MatriculaQuery(get_called_class());
    }

}
