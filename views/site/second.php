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
            'weight_one_portion',
        ],
    ]) ?>

    <div>
        <?= Html::a('Экспорт', 'second-export', ['class' => 'btn btn-primary p-2 m-3']) ?>
    </div>

</div>