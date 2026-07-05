<?php

namespace frontend\controllers;

use yii;
use frontend\models\Loans;
use frontend\models\LoansSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use frontend\models\Repayments;
use common\models\User;
use frontend\models\Customer;

/**
 * LoansController implements the CRUD actions for Loans model.
 */
class LoansController extends Controller
{
    /**
     * @inheritDoc
     */
    public function behaviors()
    {
        return array_merge(
            parent::behaviors(),
            [
                'verbs' => [
                    'class' => VerbFilter::className(),
                    'actions' => [
                        'delete' => ['POST'],
                    ],
                ],
            ]
        );
    }

    /**
     * Lists all Loans models.
     *
     * @return string
     */
    public function actionIndex()
{
    $dataProvider = new \yii\data\ActiveDataProvider([
        'query' => \frontend\models\Loans::find(),
    ]);

    return $this->render('index', [
        'dataProvider' => $dataProvider,
    ]);
}

public function actionDashboard()
{
    $totalLoans = \frontend\models\Loans::find()->count();

    $activeLoans = \frontend\models\Loans::find()
        ->where(['status' => 'Active'])
        ->count();

    $paidLoans = \frontend\models\Loans::find()
        ->where(['status' => 'Paid'])
        ->count();

    $totalLent = \frontend\models\Loans::find()
        ->sum('amount');

    $totalRepayments = \frontend\models\Repayments::find()
        ->sum('amount_paid');

    $outstanding = $totalLent - $totalRepayments;

    return $this->render('dashboard', [
        'totalLoans' => $totalLoans,
        'activeLoans' => $activeLoans,
        'paidLoans' => $paidLoans,
        'totalLent' => $totalLent,
        'totalRepayments' => $totalRepayments,
        'outstanding' => $outstanding,
    ]);
}

public function actionReceiptPdf($id)
{
    $loan = \frontend\models\Loans::findOne($id);

    if (!$loan) {
        throw new \yii\web\NotFoundHttpException('Loan not found.');
    }

    $customer = \frontend\models\Customer::findOne($loan->customer_id);

    $html = "
<style>
    body { font-family: Arial, sans-serif; font-size: 12px; }
    .header { text-align: center; border-bottom: 2px solid #333; padding-bottom: 10px; }
    .title { font-size: 20px; font-weight: bold; }
    .sub { font-size: 12px; color: #555; }

    .info { margin-top: 20px; }
    .info p { margin: 4px 0; }

    .box {
        margin-top: 20px;
        border: 1px solid #ddd;
        padding: 10px;
    }

    .row { display: flex; justify-content: space-between; margin: 5px 0; }

    .label { font-weight: bold; }

    .status {
        margin-top: 15px;
        font-size: 16px;
        font-weight: bold;
        color: green;
    }

    .footer {
        margin-top: 40px;
        text-align: center;
        font-size: 10px;
        color: #777;
    }
</style>

<div class='header'>
    <div class='title'>BENJAMIN MICROFINANCE</div>
    <div class='sub'>OFFICIAL LOAN REPAYMENT RECEIPT</div>
</div>

<div class='info'>
    <p><span class='label'>Receipt Date:</span> " . date('Y-m-d H:i:s') . "</p>
    <p><span class='label'>Receipt No:</span> REC-" . str_pad($loan->loan_id, 6, '0', STR_PAD_LEFT) . "</p>
</div>

<div class='box'>
    <div class='row'>
        <span class='label'>Customer:</span>
        <span>{$customer->full_name}</span>
    </div>

    <div class='row'>
        <span class='label'>Phone:</span>
        <span>{$customer->phone}</span>
    </div>

    <div class='row'>
        <span class='label'>Loan ID:</span>
        <span>{$loan->loan_id}</span>
    </div>

    <div class='row'>
        <span class='label'>Loan Amount:</span>
        <span>" . number_format($loan->amount) . "</span>
    </div>

    <div class='row'>
        <span class='label'>Amount Paid:</span>
        <span>" . number_format($loan->amount_paid) . "</span>
    </div>

    <div class='row'>
        <span class='label'>Balance:</span>
        <span>" . number_format($loan->balance) . "</span>
    </div>
</div>

<div class='status'>
    PAYMENT RECEIVED SUCCESSFULLY
</div>

<div class='footer'>
    This is a system-generated receipt and does not require a signature.<br>
    Thank you for doing business with us.
</div>
";

    \frontend\components\PdfGenerator::generate(
        $html,
        'Receipt-' . $loan->loan_id . '.pdf'
    );
}

    /**
     * Displays a single Loans model.
     * @param int $loan_id Loan ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($loan_id)
    {
        return $this->render('view', [
            'model' => $this->findModel($loan_id),
        ]);
    }

    /**
     * Creates a new Loans model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
{
    $model = new Loans();

    if ($model->load(Yii::$app->request->post())) {

        $user = \common\models\User::findOne(Yii::$app->user->id);

        $customer = \frontend\models\Customer::findOne([
            'username' => $user->username
    ]);

    if ($customer === null) {

        $customer = new \frontend\models\Customer();
        $customer->username = $user->username;
        $customer->email = $user->email;
        $customer->full_name = $user->username;
        $customer->save(false);
    }

    $model->customer_id = $customer->customer_id;

        $model->status = 'Pending';
        $model->application_date = date('Y-m-d');

        $loanType = \frontend\models\LoanTypes::findOne($model->type_id);

        $rate = $loanType->interest_rate / 100;
        $time = $model->duration_months / 12;

        $interest = $model->amount * $rate * $time;
        $total = $model->amount + $interest;

        $model->total_repayment = $total;
        $model->monthly_installment = $total / $model->duration_months;

        $log = new \frontend\models\ActivityLog();
        $log->user_id = Yii::$app->user->id;
        $log->action = 'Loan Approved';
        $log->description = 'Loan #' . $model->loan_id . ' approved';

        $log->entity_type = 'loan';
        $log->entity_id = $model->loan_id;

        $log->save();

        if ($model->save()) {
            return $this->redirect(['site/customer-dashboard']);
        }
    }

    return $this->render('create', [
        'model' => $model,
    ]);
}

public function actionDefaulters()
{
    $loans = \frontend\models\Loans::find()
        ->where(['status' => 'Approved'])
        ->all();

    return $this->render('defaulters', [
        'loans' => $loans,
    ]);
}

public function actionPending()
{
    $loans = \frontend\models\Loans::find()
        ->where(['status' => 'Pending'])
        ->all();

    return $this->render('pending', [
        'loans' => $loans,
    ]);
}

public function actionApprove($id)
{
    $loan = Loans::findOne($id);
    if ($loan) {
        $loan->status = 'Approved';
        $loan->save();
    }    
    return $this->redirect(['site/staff-dashboard']);
}

public function actionReject($id)
{
    $loan = Loans::findOne($id);
    if ($loan) {
        $loan->status = 'Rejected';
        $loan->save();
    }
    return $this->redirect(['site/staff-dashboard']);
}

    /**
     * Updates an existing Loans model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $loan_id Loan ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($loan_id)
    {
        $model = $this->findModel($loan_id);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['view', 'loan_id' => $model->loan_id]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing Loans model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $loan_id Loan ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($loan_id)
    {
        $this->findModel($loan_id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the Loans model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $loan_id Loan ID
     * @return Loans the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($loan_id)
    {
        if (($model = Loans::findOne(['loan_id' => $loan_id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }

}


