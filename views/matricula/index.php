<?php

use app\models\Matricula;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\widgets\Pjax;
/** @var yii\web\View $this */
/** @var app\models\MatriculaSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = Yii::t('app', 'Matriculas');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="matricula-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a(Yii::t('app', 'Create Matricula'), ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php Pjax::begin(); ?>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'idestudiante',
            'idmateria',
            'fecha',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, Matricula $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'idestudiante' => $model->idestudiante, 'idmateria' => $model->idmateria]);
                 }
            ],
        ],
    ]); ?>

    <?php Pjax::end(); ?>

</div>
