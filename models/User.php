<?php

namespace app\models;

use Yii;
use yii\web\IdentityInterface;

/**
 * This is the model class for table "user".
 *
 * @property int $id
 * @property string $email
 * @property string $login
 * @property string $phone
 * @property string $password
 * @property string $username
 * @property string|null $authKey
 */
class User extends \yii\db\ActiveRecord  implements IdentityInterface
{
    public $passwordRepeat;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'user';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['authKey'], 'default', 'value' => null],
            [['email', 'login', 'phone', 'password', 'username'], 'required'],
            [['email', 'login', 'phone', 'password', 'username', 'authKey'], 'string', 'max' => 255],
            ['passwordRepeat', 'compare', 'compareAttribute' => 'password'],
            ['password', 'string', 'min' => 4],
            ['login', 'unique'],
        ];
    }

    public function validatePassword($password) {
        return Yii::$app->security->validatePassword($password, $this->password);
    }

    public static function findByUsername($login) {
        return static::findOne(['login' => $login]);
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'email' => 'Email',
            'login' => 'Логин',
            'phone' => 'Телефон',
            'password' => 'Пароль',
            'passwordRepeat' => 'Повторите пароль',
            'username' => 'ФИО',
            'authKey' => 'Auth Key',
        ];
    }

     public static function findIdentity($id)
    {
        return static::findOne($id);
    }

    public static function findIdentityByAccessToken($token, $type = null)
    {
        return static::findOne(['access_token' => $token]);
    }

    public function getId()
    {
        return $this->id;
    }

    public function getAuthKey()
    {
        return $this->authKey;
    }

    public function validateAuthKey($authKey)
    {
        return $this->authKey === $authKey;
    }

}
