<?php

declare(strict_types=1);

namespace common\models;

use Yii;
use yii\base\Model;
use common\models\User;  

class LoginForm extends Model
{
    public string $username = '';
    public string $password = '';
    public bool $rememberMe = true;

    private ?User $_user = null;

    public function rules(): array
    {
        return [
            [['username', 'password'], 'required'],
            ['rememberMe', 'boolean'],
            ['password', 'validatePassword'],
        ];
    }

    public function validatePassword(string $attribute, array|null $params): void
{
    if ($this->hasErrors()) {
        return;
    }

    $user = $this->getUser();

    if (!$user || !Yii::$app->security->validatePassword($this->password, $user->password_hash)) {
        $this->addError($attribute, 'Incorrect username or password.');
    }
}

    public function login(): bool
{
    if (!$this->validate()) {
        return false;
    }

    $user = $this->getUser();

    if (!$user) {
        return false;
    }

    // IMPORTANT: password check
    if (!Yii::$app->security->validatePassword($this->password, $user->password_hash)) {
        return false;
    }

    // login user
    if (Yii::$app->user->login($user, $this->rememberMe ? 3600 * 24 * 30 : 0)) {

        // store role for debugging
        Yii::$app->session->set('role', $user->role);
        Yii::$app->session->set('username', $user->username);

        return true;
    }

    return false;
}

    protected function getUser(): ?User
    {
        if ($this->_user === null) {
            $this->_user = User::findByUsername($this->username);
        }

        return $this->_user;
    }
}