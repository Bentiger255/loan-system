<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var frontend\models\LoanTypes $model */

$this->title = 'Create Loan Types';
$this->params['breadcrumbs'][] = ['label' => 'Loan Types', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="loan-types-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
