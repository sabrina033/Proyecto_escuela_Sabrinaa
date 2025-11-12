<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Profesor $model */

$this->title = Yii::t('app', 'Update Profesor: {name}', [
    'name' => $model->idprofesor,
]);
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Profesors'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->idprofesor, 'url' => ['view', 'idprofesor' => $model->idprofesor]];
$this->params['breadcrumbs'][] = Yii::t('app', 'Update');
?>
<div class="profesor-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
