<?php

use yii\grid\GridView;
use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\Food $model */

?>
<div class="food-view">

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'columns' => [
            'food_title',
            'product_title',
            'category_title',
            'before_work_title',
        ],
    ]) ?>

    <div>
        <?= Html::a('Экспорт', 'first-export', ['class' => 'btn btn-primary p-2 m-3']) ?>
    </div>

</div>