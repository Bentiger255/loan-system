<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var frontend\models\Repayments $model */

$this->title = 'Create Repayments';
$this->params['breadcrumbs'][] = ['label' => 'Repayments', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="repayments-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
