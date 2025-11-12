<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "materia".
 *
 * @property int $idmateria
 * @property string|null $nombre
 * @property int|null $idprofesor
 *
 * @property Estudiante[] $idestudiantes
 * @property Profesor $idprofesor0
 * @property Matricula[] $matriculas
 */
class Materia extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'materia';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['nombre', 'idprofesor'], 'default', 'value' => null],
            [['idprofesor'], 'integer'],
            [['nombre'], 'string', 'max' => 100],
            [['idprofesor'], 'exist', 'skipOnError' => true, 'targetClass' => Profesor::class, 'targetAttribute' => ['idprofesor' => 'idprofesor']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'idmateria' => Yii::t('app', 'Idmateria'),
            'nombre' => Yii::t('app', 'Nombre'),
            'idprofesor' => Yii::t('app', 'Idprofesor'),
        ];
    }

    /**
     * Gets query for [[Idestudiantes]].
     *
     * @return \yii\db\ActiveQuery|EstudianteQuery
     */
    public function getIdestudiantes()
    {
        return $this->hasMany(Estudiante::class, ['idestudiante' => 'idestudiante'])->viaTable('matricula', ['idmateria' => 'idmateria']);
    }

    /**
     * Gets query for [[Idprofesor0]].
     *
     * @return \yii\db\ActiveQuery|ProfesorQuery
     */
    public function getIdprofesor0()
    {
        return $this->hasOne(Profesor::class, ['idprofesor' => 'idprofesor']);
    }

    /**
     * Gets query for [[Matriculas]].
     *
     * @return \yii\db\ActiveQuery|MatriculaQuery
     */
    public function getMatriculas()
    {
        return $this->hasMany(Matricula::class, ['idmateria' => 'idmateria']);
    }

    /**
     * {@inheritdoc}
     * @return MateriaQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new MateriaQuery(get_called_class());
    }

}
