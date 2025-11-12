<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Estudiante $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="estudiante-form">

    <?php $form = ActiveForm::begin([
    'options' => ['enctype' => 'multipart/form-data']
   ]); ?>


<?php if ($model->Imagen): ?>
    <div class="form-group">
        <?= Html::label('Imagen actual') ?>
        <div>
            <?= Html::img(Yii::getAlias('@web/' . $model->Imagen), [
                'style' => 'width: 200px; border-radius: 10px; margin-top: 10px;'
            ]) ?>
        </div>
    </div>
<?php endif; ?>


    
    <?= $form->field($model, 'nombre')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'correo')->textInput(['maxlength' => true]) ?>

    
    <?= $form->field($model, 'imageFile')->fileInput()-> label ('Seleccionatr imagen') ?>

    <div class="form-group">
        <?= Html::submitButton(Yii::t('app', 'Save'), ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
