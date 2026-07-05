<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var frontend\models\Repayments $model */

$this->title = 'Update Repayments: ' . $model->repayment_id;
$this->params['breadcrumbs'][] = ['label' => 'Repayments', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->repayment_id, 'url' => ['view', 'repayment_id' => $model->repayment_id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="repayments-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
