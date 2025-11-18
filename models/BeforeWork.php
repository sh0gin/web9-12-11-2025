<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "before_work".
 *
 * @property int $id
 * @property string $title
 *
 * @property Composition[] $compositions
 */
class BeforeWork extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'before_work';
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
     * Gets query for [[Compositions]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCompositions()
    {
        return $this->hasMany(Composition::class, ['before_work_id' => 'id']);
    }

    public static function getTitle($id) {
        return static::findOne($id)->title;
    }

}
