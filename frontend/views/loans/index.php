<?php

use frontend\models\Loans;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var frontend\models\LoansSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Loans';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="loans-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Loans', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

   <?= \yii\grid\GridView::widget([
    'dataProvider' => $dataProvider,
    'columns' => [
        ['class' => 'yii\grid\SerialColumn'],

        'loan_id',
        'customer_id',
        'type_id',
        'amount',
        'duration_months',
        'status',
        'application_date',

        [
    'class' => 'yii\grid\ActionColumn',
    'template' => '{view} {update} {delete} {receipt}',

    'buttons' => [
        'receipt' => function ($url, $model) {
            return \yii\helpers\Html::a(
                '📄 Receipt',
                ['receipt-pdf', 'id' => $model->loan_id],
                ['class' => 'btn btn-success btn-sm']
            );
        },
    ],

    'urlCreator' => function ($action, $model, $key, $index) {
        return \yii\helpers\Url::to([$action, 'loan_id' => $model->loan_id]);
    },
],
    ],
]); ?>


</div>
