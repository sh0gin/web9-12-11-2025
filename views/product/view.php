<?php

use app\models\CategoryProduct;
use app\models\Measurment;
use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\Product $model */

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Продукты', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="product-view">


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
            'calories',
            [
                'attribute' => 'category_product_id',
                'value' => CategoryProduct::getTitle($model->category_product_id)
            ],
            'title',
            [
                'attribute' => 'measurement_id',
                'value' => Measurment::getTitle($model->category_product_id)
            ],
            'cost_for_one',
        ],
    ]) ?>

</div>
