<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Estudiante $model */

$this->title = Yii::t('app', 'Update Estudiante: {name}', [
    'name' => $model->idestudiante,
]);
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Estudiantes'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->idestudiante, 'url' => ['view', 'idestudiante' => $model->idestudiante]];
$this->params['breadcrumbs'][] = Yii::t('app', 'Update');
?>
<div class="estudiante-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
