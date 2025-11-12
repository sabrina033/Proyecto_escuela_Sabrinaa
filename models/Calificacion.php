<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "calificacion".
 *
 * @property int $idcalificacion
 * @property int|null $idestudiante
 * @property int|null $idmateria
 * @property float|null $nota
 *
 * @property Matricula $idestudiante0
 */
class Calificacion extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'calificacion';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['idestudiante', 'idmateria', 'nota'], 'default', 'value' => null],
            [['idestudiante', 'idmateria'], 'integer'],
            [['nota'], 'number'],
            [['idestudiante', 'idmateria'], 'exist', 'skipOnError' => true, 'targetClass' => Matricula::class, 'targetAttribute' => ['idestudiante' => 'idestudiante', 'idmateria' => 'idmateria']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'idcalificacion' => Yii::t('app', 'Idcalificacion'),
            'idestudiante' => Yii::t('app', 'Idestudiante'),
            'idmateria' => Yii::t('app', 'Idmateria'),
            'nota' => Yii::t('app', 'Nota'),
        ];
    }

    /**
     * Gets query for [[Idestudiante0]].
     *
     * @return \yii\db\ActiveQuery|MatriculaQuery
     */
    public function getIdestudiante0()
    {
        return $this->hasOne(Matricula::class, ['idestudiante' => 'idestudiante', 'idmateria' => 'idmateria']);
    }

    /**
     * {@inheritdoc}
     * @return CalificacionQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new CalificacionQuery(get_called_class());
    }

}
