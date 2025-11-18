<?php

use app\models\BeforeWork;
use app\models\CategoryFood;
use app\models\CategoryProduct;
use app\models\Measurment;
use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\Composition $model */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Состав', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="composition-view">


    <p>
        <?= Html::a('Обновить', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Удалить', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'count_food',
            'sequence',
            'count_portion',
            [
                'attribute' => 'before_work_id',
                'value' => BeforeWork::getTitle($model->before_work_id),
            ],
            [
                'attribute' => 'Название блюда',
                'value' => $model->food->title,
            ],
            [
                'attribute' => 'Рецепт',
                'value' => $model->food->recipe,
            ],
            [
                'attribute' => 'Вес блюда',
                'value' => $model->food->weight,
            ],
            [
                'attribute' => 'Категория блюда',
                'value' => CategoryFood::getTitle($model->food->category_food_id),
            ],
            [
                'attribute' => 'Название продукта',
                'value' => $model->product->title,
            ],
            [
                'attribute' => 'Калории',
                'value' => $model->product->calories,
            ],
            [
                'attribute' => 'Категория продукта',
                'value' => CategoryProduct::getTitle($model->product->category_product_id),
            ],
            [
                'attribute' => 'Единица измерения',
                'value' => Measurment::getTitle($model->product->measurement_id),
            ],
            [
                'attribute' => 'Цена',
                'value' => $model->product->cost_for_one,
            ],
        ],
    ]) ?>

</div>
