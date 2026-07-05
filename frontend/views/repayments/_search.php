<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var frontend\models\RepaymentsSearch $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="repayments-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'repayment_id') ?>

    <?= $form->field($model, 'loan_id') ?>

    <?= $form->field($model, 'amount_paid') ?>

    <?= $form->field($model, 'payment_date') ?>

    <?= $form->field($model, 'balance') ?>

    <div class="form-group">
        <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
