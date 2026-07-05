<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var frontend\models\Loans $model */

$this->title = 'Update Loans: ' . $model->loan_id;
$this->params['breadcrumbs'][] = ['label' => 'Loans', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->loan_id, 'url' => ['view', 'loan_id' => $model->loan_id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="loans-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
