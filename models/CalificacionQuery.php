<?php

namespace app\models;

/**
 * This is the ActiveQuery class for [[Calificacion]].
 *
 * @see Calificacion
 */
class CalificacionQuery extends \yii\db\ActiveQuery
{
    /*public function active()
    {
        return $this->andWhere('[[status]]=1');
    }*/

    /**
     * {@inheritdoc}
     * @return Calificacion[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * {@inheritdoc}
     * @return Calificacion|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }
}
