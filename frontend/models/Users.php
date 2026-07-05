<?php

namespace frontend\models;

use Yii;
use yii\db\ActiveRecord;
use yii\web\IdentityInterface;

class Users extends ActiveRecord implements IdentityInterface
{
    public static function tableName()
    {
        return 'user';
    }

    /**
     * Find identity by ID (Yii login system)
     */
    public static function findIdentity($id)
{
    return static::find()
        ->where([
            'id' => $id,
            'status' => self::STATUS_ACTIVE
        ])
        ->one();
}

    /**
     * Required by IdentityInterface (not used in your system)
     */
    public static function findIdentityByAccessToken($token, $type = null)
    {
        return null;
    }

    /**
     * Find user by username
     */
    public static function findByUsername($username)
    {
        return static::findOne(['username' => $username]);
    }

    /**
     * Return user ID
     */
    public function getId()
    {
        return $this->id;
    }

    /**
     * Auth key (optional but required by interface)
     */
    public function getAuthKey()
    {
        return $this->auth_key ?? null;
    }

    public function validateAuthKey($authKey)
    {
        return $this->auth_key === $authKey;
    }

    /**
     * Password validation (IMPORTANT)
     */
    public function validatePassword($password)
    {
        return Yii::$app->security->validatePassword(
            $password,
            $this->password_hash
        );
    }

    /**
     * Validation rules (for forms if needed)
     */
    public function rules()
    {
        return [
            [['username', 'password_hash', 'role'], 'required'],
            [['username'], 'string', 'max' => 50],
            [['password_hash'], 'string', 'max' => 255],
            [['role'], 'string', 'max' => 20],
            [['username'], 'unique'],
        ];
    }
}