<?php

declare(strict_types=1);

return [
    'bootstrap' => [
        \common\bootstrap\MailerBootstrap::class,
    ],

    'aliases' => [
        '@bower' => '@vendor/bower-asset',
        '@npm' => '@vendor/npm-asset',
    ],

    'vendorPath' => dirname(dirname(__DIR__)) . '/vendor',

    'components' => [

        // ✅ AUTH SYSTEM (FIXED)
        'user' => [
            'identityClass' => \frontend\models\Users::class,
            'enableAutoLogin' => true,
            'identityCookie' => [
                'name' => '_identity-frontend',
                'httpOnly' => true,
            ],
        ],

        // ✅ RBAC (OK)
        'authManager' => [
            'class' => yii\rbac\DbManager::class,
        ],

        // cache
        'cache' => [
            'class' => \yii\caching\FileCache::class,
        ],
    ],
];