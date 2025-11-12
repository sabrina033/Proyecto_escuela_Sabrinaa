<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Matricula $model */

$this->title = Yii::t('app', 'Update Matricula: {name}', [
    'name' => $model->idestudiante,
]);
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Matriculas'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->idestudiante, 'url' => ['view', 'idestudiante' => $model->idestudiante, 'idmateria' => $model->idmateria]];
$this->params['breadcrumbs'][] = Yii::t('app', 'Update');
?>
<div class="matricula-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
