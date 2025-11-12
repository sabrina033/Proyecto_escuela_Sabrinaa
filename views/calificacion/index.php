<?php

use app\models\Calificacion;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\widgets\Pjax;
/** @var yii\web\View $this */
/** @var app\models\CalificacionSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = Yii::t('app', 'Calificacions');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="calificacion-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a(Yii::t('app', 'Create Calificacion'), ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php Pjax::begin(); ?>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'idcalificacion',
            'idestudiante',
            'idmateria',
            'nota',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, Calificacion $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'idcalificacion' => $model->idcalificacion]);
                 }
            ],
        ],
    ]); ?>

    <?php Pjax::end(); ?>

</div>
