<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use frontend\models\Loans;

/** @var yii\web\View $this */
/** @var frontend\models\Repayments $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="repayments-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'loan_id')->dropDownList(
    ArrayHelper::map(
        Loans::find()->all(),
        'loan_id',
        'loan_id'
    ),
    ['prompt' => 'Select Loan']
) ?>

    <?= $form->field($model, 'amount_paid')->textInput(['maxlength' => true]) ?>


    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
