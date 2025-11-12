<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Materia $model */

$this->title = Yii::t('app', 'Update Materia: {name}', [
    'name' => $model->idmateria,
]);
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Materias'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->idmateria, 'url' => ['view', 'idmateria' => $model->idmateria]];
$this->params['breadcrumbs'][] = Yii::t('app', 'Update');
?>
<div class="materia-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
