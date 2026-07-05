<?php

use frontend\models\Repayments;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var frontend\models\RepaymentsSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Repayments';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="repayments-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Repayments', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'repayment_id',
            'loan_id',
            'amount_paid',
            'payment_date',
            'balance',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, Repayments $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'repayment_id' => $model->repayment_id]);
                 }
            ],
        ],
    ]); ?>


</div>
