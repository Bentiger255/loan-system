<?php

namespace console\controllers;

use Yii;
use yii\console\Controller;

class RbacController extends Controller
{
    public function actionInit()
    {
        $auth = Yii::$app->authManager;

        // Clear old roles (safe reset)
        $auth->removeAll();

        // CREATE ROLES
        $admin = $auth->createRole('admin');
        $auth->add($admin);

        $staff = $auth->createRole('staff');
        $auth->add($staff);

        $user = $auth->createRole('user');
        $auth->add($user);

        echo "Roles created successfully!\n";
    }

    public function actionAssign($userId, $roleName)
{
    $auth = Yii::$app->authManager;

    $role = $auth->getRole($roleName);

    if ($role) {
        $auth->assign($role, $userId);
        echo "Role assigned successfully!\n";
    } else {
        echo "Role not found!\n";
    }
}
}