<?php

namespace frontend\controllers;
use Yii;
use frontend\models\Repayments;
use frontend\models\RepaymentsSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use frontend\models\Loans;

/**
 * RepaymentsController implements the CRUD actions for Repayments model.
 */
class RepaymentsController extends Controller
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
     * Lists all Repayments models.
     *
     * @return string
     */

    public function actionTest()
{
    $repayments = \frontend\models\Repayments::find()->all();

    echo "<pre>";
    var_dump($repayments);
    exit;
}

    


    public function actionIndex()
    {
        $searchModel = new RepaymentsSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Repayments model.
     * @param int $repayment_id Repayment ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($repayment_id)
    {
        return $this->render('view', [
            'model' => $this->findModel($repayment_id),
        ]);
    }

    /**
     * Creates a new Repayments model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
   public function actionCreate()
{
    $model = new Repayments();

    if ($model->load(Yii::$app->request->post())) {

        $loan = Loans::findOne($model->loan_id);

        if (!$loan) {
            throw new NotFoundHttpException("Loan not found.");
        }

        // ❌ prevent overpayment
        if ($model->amount > $loan->balance) {
            Yii::$app->session->setFlash('error', 'Payment exceeds loan balance.');
            return $this->redirect(['create']);
        }

        // 🔒 START TRANSACTION (VERY IMPORTANT)
        $transaction = Yii::$app->db->beginTransaction();

        try {

            // 1. save repayment
            if ($model->save()) {

                // 2. update loan
                $loan->amount_paid += $model->amount;
                $loan->balance -= $model->amount;
                $loan->save(false);

                // 3. commit everything
                $transaction->commit();

                // 4. generate receipt PDF
                return $this->generateReceiptPdf($model->repayment_id);
            }

        } catch (\Exception $e) {

            // rollback if anything fails
            $transaction->rollBack();

            throw $e;
        }
    }

    return $this->render('create', [
        'model' => $model,
    ]);
}   


public function actionReceipt($id)
{
    $repayment = \frontend\models\Repayments::findOne($id);

    $loan = \frontend\models\Loans::findOne($repayment->loan_id);

    $customer = \frontend\models\Customers::findOne($loan->customer_id);

    $balance = $loan->amount - $loan->amount_paid;

    return $this->render('receipt', [
        'repayment' => $repayment,
        'loan' => $loan,
        'customer' => $customer,
        'balance' => $balance,
    ]);
}

protected function generateReceiptPdf($repaymentId)
{
    $repayment = Repayments::findOne($repaymentId);
    $loan = Loans::findOne($repayment->loan_id);
    $customer = Customers::findOne($loan->customer_id);

    $html = "
    <h2 style='text-align:center;'>PAYMENT RECEIPT</h2>
    <hr>

    <p><b>Receipt ID:</b> REP-" . str_pad($repayment->repayment_id, 6, '0', STR_PAD_LEFT) . "</p>
    <p><b>Date:</b> " . date('Y-m-d H:i:s') . "</p>

    <p><b>Customer:</b> {$customer->full_name}</p>
    <p><b>Phone:</b> {$customer->phone}</p>

    <hr>

    <p><b>Loan ID:</b> {$loan->loan_id}</p>
    <p><b>Payment Amount:</b> " . number_format($repayment->amount) . "</p>
    <p><b>Total Paid:</b> " . number_format($loan->amount_paid) . "</p>
    <p><b>Remaining Balance:</b> " . number_format($loan->balance) . "</p>

    <hr>

    <h3 style='color:green;'>STATUS: PAYMENT RECEIVED</h3>
    ";

    $mpdf = new \Mpdf\Mpdf();
    $mpdf->WriteHTML($html);

    return $mpdf->Output("receipt-{$repayment->repayment_id}.pdf", 'D');
}

    /**
     * Updates an existing Repayments model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $repayment_id Repayment ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($repayment_id)
    {
        $model = $this->findModel($repayment_id);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['view', 'repayment_id' => $model->repayment_id]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing Repayments model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $repayment_id Repayment ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($repayment_id)
    {
        $this->findModel($repayment_id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the Repayments model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $repayment_id Repayment ID
     * @return Repayments the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($repayment_id)
    {
        if (($model = Repayments::findOne(['repayment_id' => $repayment_id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
