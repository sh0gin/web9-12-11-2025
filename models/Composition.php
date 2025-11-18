<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "composition".
 *
 * @property int $id
 * @property int $count_food
 * @property int $sequence
 * @property int $count_portion
 * @property int $before_work_id
 * @property int $food_id
 * @property int $product_id
 *
 * @property BeforeWork $beforeWork
 * @property Food $food
 * @property Product $product
 */
class Composition extends \yii\db\ActiveRecord
{
    public $food_title;
    public $product_title;
    public $category_title;
    public $before_work_title;
    public $weight_one_portion;
    public $product_pryn;
    public $s;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'composition';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['count_food', 'sequence', 'count_portion', 'before_work_id', 'food_id', 'product_id'], 'required'],
            [['count_food', 'sequence', 'count_portion', 'before_work_id', 'food_id', 'product_id'], 'integer'],
            [['before_work_id'], 'exist', 'skipOnError' => true, 'targetClass' => BeforeWork::class, 'targetAttribute' => ['before_work_id' => 'id']],
            [['food_id'], 'exist', 'skipOnError' => true, 'targetClass' => Food::class, 'targetAttribute' => ['food_id' => 'id']],
            [['product_id'], 'exist', 'skipOnError' => true, 'targetClass' => Product::class, 'targetAttribute' => ['product_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'count_food' => 'Количество еды',
            'sequence' => 'Последовательность',
            'count_portion' => 'Количество порций',
            'before_work_id' => 'Требует обработки до приготовления?',
            'food_id' => 'Блюдо',
            'product_id' => 'Продукт',
            'food_title' => 'Блюдо',
            'product_title' => 'Продукт',
            'category_title' => 'Категория продукта',
            'before_work_title' => 'Обработка',
            'weight_one_portion' => 'Калории одной порции',
            'product_pryn' => 'Продуктов в блюде из категории пряности',
            's' => 'Последовательность',
        ];
    }

    /**
     * Gets query for [[BeforeWork]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBeforeWork()
    {
        return $this->hasOne(BeforeWork::class, ['id' => 'before_work_id']);
    }

    /**
     * Gets query for [[Food]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getFood()
    {
        return $this->hasOne(Food::class, ['id' => 'food_id']);
    }

    /**
     * Gets query for [[Product]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProduct()
    {
        return $this->hasOne(Product::class, ['id' => 'product_id']);
    }

}
