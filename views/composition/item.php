<?php

use app\models\BeforeWork;
use app\models\CategoryFood;
use app\models\CategoryProduct;
use app\models\Measurment;
use yii\helpers\Html;

?>
<div class="border p-2 m-3">
    <div>
        Количество продукта: <?= $model->count_food ?>
    </div>
    <div>
        Последовательность добавление продукта: <?= $model->sequence ?>
    </div>
    <div>
        Количество порций: <?= $model->count_portion ?>
    </div>
    <div>
        Требуется обработка: <?= BeforeWork::getTitle($model->before_work_id) ?>
    </div>
    <div>
        Название блюда: <?= $model->food->title ?>
    </div>
    <div>
        Рецепт: <?= $model->food->recipe ?>
    </div>
    <div>
        Вес блюда: <?= $model->food->weight ?>
    </div>
    <div>
        Категория блюда: <?= CategoryFood::getTitle($model->food->category_food_id) ?>
    </div>

    <div>
        Название продукта: <?= $model->product->title ?>
    </div>
    <div>
        Калории: <?= $model->product->calories ?>
    </div>
    <div>
        Категория продукта: <?= CategoryProduct::getTitle($model->product->category_product_id) ?>
    </div>
    <div>
        Единица измерения: <?= Measurment::getTitle($model->product->measurement_id) ?>
    </div>
    <div>
        Цена: <?= $model->product->cost_for_one ?>
    </div>


    <?= Html::a('Просмотр', ['view', 'id' => $model->id], ['class' => 'btn btn-primary p-2']) ?>
</div>