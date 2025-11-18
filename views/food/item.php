<?php

use app\models\CategoryFood;
use yii\helpers\Html;

?>
<div class="border p-2 m-3">
    <div>
        Название: <?= $model->title ?>
    </div>
    <div>
        Рецепт: <?= $model->recipe ?>
    </div>
    <div>
        Вес: <?= $model->weight ?>
    </div>
    <div>
        Категория: <?= CategoryFood::getTitle($model->category_food_id) ?>
    </div>


    <?= Html::a('Просмотр', ['view', 'id' => $model->id], ['class' => 'btn btn-primary p-2']) ?>
</div>