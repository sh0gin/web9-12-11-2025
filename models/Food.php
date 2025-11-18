<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "food".
 *
 * @property int $id
 * @property string $title
 * @property string $recipe
 * @property int $weight
 * @property int $category_food_id
 *
 * @property CategoryFood $categoryFood
 * @property Composition[] $compositions
 */
class Food extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'food';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['title', 'recipe', 'weight', 'category_food_id'], 'required'],
            [['weight', 'category_food_id'], 'integer'],
            [['title', 'recipe'], 'string', 'max' => 255],
            [['category_food_id'], 'exist', 'skipOnError' => true, 'targetClass' => CategoryFood::class, 'targetAttribute' => ['category_food_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'title' => 'Название',
            'recipe' => 'Рецепт',
            'weight' => 'Вес',
            'category_food_id' => 'Категория',
        ];
    }

    /**
     * Gets query for [[CategoryFood]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCategoryFood()
    {
        return $this->hasOne(CategoryFood::class, ['id' => 'category_food_id']);
    }

    /**
     * Gets query for [[Compositions]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCompositions()
    {
        return $this->hasMany(Composition::class, ['food_id' => 'id']);
    }

}
