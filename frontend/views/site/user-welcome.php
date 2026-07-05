<?php

use yii\helpers\Html;

$this->title = 'Welcome';
?>

<div class="container mt-5">

    <div class="card shadow border-0">
        <div class="card-body text-center p-5">

            <h2 class="mb-3">
                Welcome, <?= Yii::$app->user->identity->username ?> 👋
            </h2>

            <p class="lead">
                Thank you for choosing our Loan Management System.
            </p>

            <p class="text-muted">
                We are committed to helping you access financing quickly,
                securely, and transparently.
            </p>

            <p>
                To get started, submit your first loan application.
                Our team will review it and notify you once a decision is made.
            </p>

            <div class="mt-4">
                <?= \yii\helpers\Html::a(
                    'APPLY FOR LOAN',
                    ['loans/create'],
                    ['class' => 'btn btn-primary btn-lg']
                ) ?>
            </div>

        </div>
    </div>

</div>