<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use frontend\models\LoanTypes;

$form = ActiveForm::begin();
?>

<!-- LOAN TYPE -->
<?= $form->field($model, 'type_id')->dropDownList(
    ArrayHelper::map(
        LoanTypes::find()->all(),
        'type_id',
        'loan_name'
    ),
    ['prompt' => 'Select Loan Type']
) ?>

<!-- AMOUNT -->
<?= $form->field($model, 'amount')->textInput(['type' => 'number']) ?>

<!-- DURATION -->
<?= $form->field($model, 'duration_months')->textInput(['type' => 'number']) ?>

<div class="form-group">
    <?= Html::submitButton('Apply Loan', [
        'class' => 'btn btn-success'
    ]) ?>
</div>

<?php ActiveForm::end(); ?>