<?php

namespace frontend\components;

use Yii;

class AccessHelper
{
    public static function isAdmin()
    {
        return Yii::$app->session->get('role') === 'admin';
    }

    public static function isStaff()
    {
        return Yii::$app->session->get('role') === 'staff';
    }

    public static function isUser()
    {
        return Yii::$app->session->get('role') === 'user';
    }
}