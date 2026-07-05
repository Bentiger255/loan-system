<?php

namespace frontend\models;

use Yii;
use yii\base\Model;
use common\models\User;

class LoginForm extends Model
{
    public $username;
    public $password;
    public $rememberMe = true;

    private $_user = null;

    public function rules()
    {
        return [
            [['username', 'password'], 'required'],
             ['rememberMe', 'boolean'],
        ];
    }

    public function login()
{
    if (!$this->validate()) {
        var_dump('validation failed');
        exit;
    }

    $user = $this->getUser();

    if ($user === null) {
        var_dump('user not found');
        exit;
    }

    if (!$user->validatePassword($this->password)) {
        var_dump('password invalid');
        exit;
    }

    if ($user->status != User::STATUS_ACTIVE) {
        var_dump('status not active', $user->status);
        exit;
    }

    var_dump('all checks passed');

    return Yii::$app->user->login($user);
}

    protected function getUser()
    {
        if ($this->_user === null) {
            $this->_user = User::findOne([
                'username' => trim($this->username)
            ]);    
        }

        return $this->_user;
    }
}