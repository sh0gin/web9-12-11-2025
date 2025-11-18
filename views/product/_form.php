<?php

use app\models\CategoryProduct;
use app\models\Measurment;
use yii\bootstrap5\Html;
use yii\bootstrap5\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Product $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="product-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'calories')->textInput() ?>

    <?= $form->field($model, 'category_product_id')->dropDownList(CategoryProduct::find()->select('title')->indexBy('id')->column(), ['prompt' => 'Выбирите из предложеннйх вариантов'])  ?>

    <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'measurement_id')->dropDownList(Measurment::find()->select('title')->indexBy('id')->column(), ['prompt' => 'Выбирите из предложеннйх вариантов']) ?>

    <?= $form->field($model, 'cost_for_one')->textInput() ?>

    <div class="form-group">
        <?= Html::submitButton('Сохранить', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
