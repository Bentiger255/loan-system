<?php

use frontend\models\LoanTypes;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var frontend\models\LoanTypesSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Loan Types';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="loan-types-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Loan Types', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'type_id',
            'loan_name',
            'interest_rate',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, LoanTypes $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'type_id' => $model->type_id]);
                 }
            ],
        ],
    ]); ?>


</div>
