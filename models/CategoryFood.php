<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "category_food".
 *
 * @property int $id
 * @property string $title
 *
 * @property Food[] $foods
 */
class CategoryFood extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'category_food';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['title'], 'required'],
            [['title'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'title' => 'Title',
        ];
    }

    /**
     * Gets query for [[Foods]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getFoods()
    {
        return $this->hasMany(Food::class, ['category_food_id' => 'id']);
    }

    public static function getTitle($id) {
        return static::findOne($id)->title;
    }

}
