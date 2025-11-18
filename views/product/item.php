<?php

use app\models\CategoryFood;
use app\models\CategoryProduct;
use app\models\Measurment;
use yii\helpers\Html;

?>
<div class="border p-2 m-3">
    <div>
        Название: <?= $model->title ?>
    </div>
    <div>
        Калории: <?= $model->calories ?>
    </div>
    <div>
        Категория продукта: <?= CategoryProduct::getTitle($model->category_product_id) ?>
    </div>
    <div>
        Единица измерения: <?= Measurment::getTitle($model->measurement_id) ?>
    </div>
    <div>
        Цена: <?= $model->cost_for_one ?>
    </div>


    <?= Html::a('Просмотр', ['view', 'id' => $model->id], ['class' => 'btn btn-primary p-2']) ?>
</div>