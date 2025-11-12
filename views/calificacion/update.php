<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Calificacion $model */

$this->title = Yii::t('app', 'Update Calificacion: {name}', [
    'name' => $model->idcalificacion,
]);
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Calificacions'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->idcalificacion, 'url' => ['view', 'idcalificacion' => $model->idcalificacion]];
$this->params['breadcrumbs'][] = Yii::t('app', 'Update');
?>
<div class="calificacion-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
