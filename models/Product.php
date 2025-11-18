<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "product".
 *
 * @property int $id
 * @property int $calories
 * @property int $category_product_id
 * @property string $title
 * @property int $measurement_id
 * @property int $cost_for_one
 *
 * @property CategoryProduct $categoryProduct
 * @property Composition[] $compositions
 * @property Measurment $measurement
 */
class Product extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'product';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['calories', 'category_product_id', 'title', 'measurement_id', 'cost_for_one'], 'required'],
            [['calories', 'category_product_id', 'measurement_id', 'cost_for_one'], 'integer'],
            [['title'], 'string', 'max' => 255],
            [['measurement_id'], 'exist', 'skipOnError' => true, 'targetClass' => Measurment::class, 'targetAttribute' => ['measurement_id' => 'id']],
            [['category_product_id'], 'exist', 'skipOnError' => true, 'targetClass' => CategoryProduct::class, 'targetAttribute' => ['category_product_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'calories' => 'Калории',
            'category_product_id' => 'Категория',
            'title' => 'Название',
            'measurement_id' => 'Единица измерения',
            'cost_for_one' => 'Цена',
        ];
    }

    /**
     * Gets query for [[CategoryProduct]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCategoryProduct()
    {
        return $this->hasOne(CategoryProduct::class, ['id' => 'category_product_id']);
    }

    /**
     * Gets query for [[Compositions]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCompositions()
    {
        return $this->hasMany(Composition::class, ['product_id' => 'id']);
    }

    /**
     * Gets query for [[Measurement]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getMeasurement()
    {
        return $this->hasOne(Measurment::class, ['id' => 'measurement_id']);
    }

}
