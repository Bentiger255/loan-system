<?php

namespace frontend\models;

use Yii;
use yii\db\ActiveRecord;
use yii\web\IdentityInterface;


class Customer extends ActiveRecord implements IdentityInterface
{
    public static function tableName()
    {
        return 'customers';
    }

    public static function findIdentity($id)
    {
        return static::findOne(['customer_id' => $id]);
    }

    public static function findIdentityByAccessToken($token, $type = null)
    {
        return null;
    }

    public static function findByUsername($username)
    {
        return static::findOne(['username' => $username]);
    }

    public function getId()
    {
        return $this->customer_id;
    }

    public function getAuthKey()
    {
        return null;
    }

    public function validateAuthKey($authKey)
    {
        return false;
    }

    public function validatePassword($password)
    {
        return Yii::$app->security->validatePassword(
            $password,
            $this->password_hash
        );
    }

    public function rules()
{
    return [
        [['full_name', 'phone', 'id_number'], 'required'],

        [['address'], 'string'],

        [['monthly_income'], 'number'],

        [['full_name', 'email'], 'string', 'max' => 100],
        [['phone'], 'string', 'max' => 20],
        [['id_number'], 'string', 'max' => 50],
    ];
}
}