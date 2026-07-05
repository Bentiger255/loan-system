<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var frontend\models\LoansSearch $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="loans-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'loan_id') ?>

    <?= $form->field($model, 'customer_id') ?>

    <?= $form->field($model, 'type_id') ?>

    <?= $form->field($model, 'amount') ?>

    <?= $form->field($model, 'duration_months') ?>

    <?php // echo $form->field($model, 'status') ?>

    <?php // echo $form->field($model, 'application_date') ?>

    <div class="form-group">
        <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
