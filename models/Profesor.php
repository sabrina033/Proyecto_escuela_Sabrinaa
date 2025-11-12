<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "profesor".
 *
 * @property int $idprofesor
 * @property string|null $nombre
 * @property string|null $especialidad
 *
 * @property Materia[] $materias
 */
class Profesor extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'profesor';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['nombre', 'especialidad'], 'default', 'value' => null],
            [['nombre', 'especialidad'], 'string', 'max' => 100],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'idprofesor' => Yii::t('app', 'Idprofesor'),
            'nombre' => Yii::t('app', 'Nombre'),
            'especialidad' => Yii::t('app', 'Especialidad'),
        ];
    }

    /**
     * Gets query for [[Materias]].
     *
     * @return \yii\db\ActiveQuery|MateriaQuery
     */
    public function getMaterias()
    {
        return $this->hasMany(Materia::class, ['idprofesor' => 'idprofesor']);
    }

    /**
     * {@inheritdoc}
     * @return ProfesorQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new ProfesorQuery(get_called_class());
    }

}
