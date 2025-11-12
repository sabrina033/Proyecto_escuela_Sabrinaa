<?php

use app\models\Estudiante;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\EstudianteSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = Yii::t('app', 'Estudiantes');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="estudiante-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a(Yii::t('app', 'Create Estudiante'), ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            //'idestudiante',
            'nombre',
            'correo',
            //'Imagen',
             [
               'attribute' => 'Imagen',
                'format' => 'html',
                'value' => function ($model) {
                
                    return $model->Imagen 
                    ? Html::img(Yii::getAlias('@web/') . $model->Imagen, ['style' => 'width:100px; border-radius:50px;'])
                    : '<span style="color:red;">(no image)</span>';
                },
             ],
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, Estudiante $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'idestudiante' => $model->idestudiante]);
                 }
            ],
        ],
    ]); ?>


</div>
