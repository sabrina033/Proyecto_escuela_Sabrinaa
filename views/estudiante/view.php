<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\Estudiante $model */

$this->title = $model->idestudiante;
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Estudiantes'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="estudiante-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a(Yii::t('app', 'Update'), ['update', 'idestudiante' => $model->idestudiante], ['class' => 'btn btn-primary']) ?>
        <?= Html::a(Yii::t('app', 'Delete'), ['delete', 'idestudiante' => $model->idestudiante], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => Yii::t('app', 'Are you sure you want to delete this item?'),
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'idestudiante',
            'nombre',
            'correo',
            //'Imagen',
             [
               'attribute' => 'Imagen',
                'format' => 'html',
                'value' => function ($model) {
                
                    return $model->Imagen 
                    ? Html::img(Yii::getAlias('@web/') . $model->Imagen, ['style' => 'width:100px; border-radius:8px;'])
                    : '<span style="color:red;">(no image)</span>';
                },
            ],
        ],
    ]) ?>

</div>
