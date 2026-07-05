<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var frontend\models\LoanTypes $model */

$this->title = 'Update Loan Types: ' . $model->type_id;
$this->params['breadcrumbs'][] = ['label' => 'Loan Types', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->type_id, 'url' => ['view', 'type_id' => $model->type_id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="loan-types-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
