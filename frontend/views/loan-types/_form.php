<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var frontend\models\LoanTypes $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="loan-types-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'loan_name')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'interest_rate')->textInput(['maxlength' => true]) ?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
