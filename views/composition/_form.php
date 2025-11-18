<?php

use app\models\BeforeWork;
use app\models\Food;
use app\models\Product;
use yii\bootstrap5\Html;
use yii\bootstrap5\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Composition $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="composition-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'count_food')->textInput() ?>

    <?= $form->field($model, 'sequence')->textInput() ?>

    <?= $form->field($model, 'count_portion')->textInput() ?>

    <?= $form->field($model, 'before_work_id')->dropDownList(BeforeWork::find()->select('title')->indexBy('id')->column(), ['prompt' => 'Выбирите из предложеннйх вариантов']) ?>

    <?= $form->field($model, 'food_id')->dropDownList(Food::find()->select('title')->indexBy('id')->column(), ['prompt' => 'Выбирите из предложеннйх вариантов']) ?>

    <?= $form->field($model, 'product_id')->dropDownList(Product::find()->select('title')->indexBy('id')->column(), ['prompt' => 'Выбирите из предложеннйх вариантов']) ?>

    <div class="form-group">
        <?= Html::submitButton('Сохранить', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
