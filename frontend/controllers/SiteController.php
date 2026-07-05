<?php

declare(strict_types=1);

namespace frontend\controllers;

use Yii;
use yii\web\Controller;
use yii\web\Response;
use yii\web\ForbiddenHttpException;

use common\models\LoginForm;
use frontend\models\ContactForm;
use frontend\models\SignupForm;
use frontend\models\PasswordResetRequestForm;
use frontend\models\ResetPasswordForm;
use frontend\models\VerifyEmailForm;
use frontend\models\ResendVerificationEmailForm;
use frontend\models\Customer;
use frontend\models\Loans;
use frontend\models\Repayments;

use yii\base\InvalidArgumentException;
use yii\web\BadRequestHttpException;
use yii\mail\MailerInterface;

class SiteController extends Controller
{
    public function __construct($id, $module, private readonly MailerInterface $mailer, $config = [])
    {
        parent::__construct($id, $module, $config);
    }

    public function actions(): array
    {
        return [
            'error' => ['class' => \yii\web\ErrorAction::class],
            'captcha' => [
                'class' => \yii\captcha\CaptchaAction::class,
                'fixedVerifyCode' => YII_ENV_TEST ? 'testme' : null,
            ],
        ];
    }

    /* =========================
     * HOME / INDEX DASHBOARD
     * ========================= */
   public function actionIndex(): string
{
    $totalCustomers = Customer::find()->count();

    $totalLoans = Loans::find()->count();

    $pendingLoans = Loans::find()
        ->where(['status' => 'Pending'])
        ->count();

    $approvedLoans = Loans::find()
        ->where(['status' => 'Approved'])
        ->count();

    $rejectedLoans = Loans::find()
        ->where(['status' => 'Rejected'])
        ->count();

    $totalRepayments = Repayments::find()->count();

    // default safe value
    $defaulters = 0;

    $loans = Loans::find()
        ->where(['status' => 'Approved'])
        ->all();

    foreach ($loans as $loan) {

        $monthsPassed = floor(
            (time() - strtotime($loan->application_date)) / (30 * 24 * 60 * 60)
        );

        $expected = $monthsPassed * $loan->monthly_installment;
        $paid = $loan->amount_paid ?? 0;

        if (($expected - $paid) > 0) {
            $defaulters++;
        }
    }

    return $this->render('index', [
        'totalCustomers' => $totalCustomers,
        'totalLoans' => $totalLoans,
        'pendingLoans' => $pendingLoans,
        'approvedLoans' => $approvedLoans,
        'rejectedLoans' => $rejectedLoans,
        'totalRepayments' => $totalRepayments,
        'defaulters' => $defaulters,
    ]);
}
    /* =========================
     * LOGIN
     * ========================= */
   public function actionLogin()
{
    if (!Yii::$app->user->isGuest) {
        return $this->goHome();
    }

    $model = new \frontend\models\LoginForm();

    if ($model->load(Yii::$app->request->post()) && $model->login()) {

        $role = Yii::$app->user->identity->role;

        if ($role === 'admin') {
            return $this->redirect(['site/admin-dashboard']);
        }

        if ($role === 'staff') {
            return $this->redirect(['site/staff-dashboard']);
        }

        if ($role === 'user') {
            return $this->redirect(['site/customer-dashboard']);
        }

        return $this->goHome();
    }

    $model->password = '';

    return $this->render('login', [
        'model' => $model,
    ]);
}

    /* =========================
     * DASHBOARDS
     * ========================= */

   public function actionAdminDashboard(): string
{
    $this->checkRole('admin');

    $totalLoans = Loans::find()->count();
    $rejectedLoans = Loans::find()->where(['status' => 'Rejected'])->count();
    $approvedLoans = Loans::find()->where(['status' => 'Approved'])->count();

    $approvalRate = $totalLoans > 0
        ? round(($approvedLoans / $totalLoans) * 100, 1)
        : 0;

    $defaultRate = $totalLoans > 0
        ? round(($rejectedLoans / $totalLoans) * 100, 1)
        : 0;

    $totalBorrowed = Loans::find()->sum('amount');
    $totalRepaid = Repayments::find()->sum('amount_paid');

    $outstandingBalance = ($totalBorrowed ?? 0) - ($totalRepaid ?? 0);

    return $this->render('admin-dashboard', [
        'totalCustomers' => Customer::find()->count(),
        'totalLoans' => $totalLoans,
        'pendingLoans' => Loans::find()->where(['status' => 'Pending'])->count(),
        'approvedLoans' => $approvedLoans,
        'rejectedLoans' => $rejectedLoans,
        'totalRepayments' => Repayments::find()->count(),

        // IMPORTANT FIXED VARIABLES
        'approvalRate' => $approvalRate,
        'defaultRate' => $defaultRate,

        // FINANCIAL DATA
        'totalBorrowed' => $totalBorrowed ?? 0,
        'totalRepaymentAmount' => $totalRepaid ?? 0,
        'outstandingBalance' => $outstandingBalance,
    ]);
}
  public function actionStaffDashboard()
{
    $this->checkRole('staff');

    // COUNTS
    $totalCustomers = Customer::find()->count();
    $totalLoans = Loans::find()->count();

    $pendingLoansCount = Loans::find()
        ->where(['status' => 'Pending'])
        ->count();

    $approvedLoans = Loans::find()
        ->where(['status' => 'Approved'])
        ->count();

    $rejectedLoans = Loans::find()
        ->where(['status' => 'Rejected'])
        ->count();

    $totalRepayments = Repayments::find()->count();

    // ACTUAL LOAN LIST (FOR TABLE)
    $pendingLoans = Loans::find()
        ->where(['status' => 'Pending'])
        ->with('customer')
        ->orderBy(['loan_id' => SORT_DESC])
        ->all();
         
    $monthlyLoans = (new \yii\db\Query())
        ->select([
            "DATE_FORMAT(application_date, '%Y-%m') AS month",
            "COUNT(*) AS total"
        ])
        ->from('loans')
        ->groupBy(['month'])
        ->orderBy(['month' => SORT_ASC])
        ->all();    

    // MONEY STATS
    $totalBorrowed = Loans::find()->sum('amount');
    $totalRepaymentAmount = Loans::find()->sum('amount_paid');
    $outstandingBalance = Loans::find()->sum('balance');

    return $this->render('staff-dashboard', [
        'totalCustomers' => $totalCustomers,
        'totalLoans' => $totalLoans,
        'pendingLoansCount' => $pendingLoansCount,
        'approvedLoans' => $approvedLoans,
        'rejectedLoans' => $rejectedLoans,
        'totalRepayments' => $totalRepayments,

        'pendingLoans' => $pendingLoans, // ARRAY ✅

        'totalBorrowed' => $totalBorrowed,
        'totalRepaymentAmount' => $totalRepaymentAmount,
        'outstandingBalance' => $outstandingBalance,
        'monthlyLoans' => $monthlyLoans, 
    ]);
}
    public function actionCustomerDashboard(): string
{
    $this->checkRole('user');

    $user = \common\models\User::findOne(Yii::$app->user->id);

    if (!$user) {
        throw new \yii\web\ForbiddenHttpException('User not found.');
    }

    // Get customer profile (IMPORTANT FIX)
    $customer = \frontend\models\Customer::find()
        ->where(['username' => $user->username])
        ->one();

    if (!$customer) {
        return $this->render('user-welcome', [
            'name' => $user->username,
        ]);
    }

    $customerId = $customer->customer_id;

    // Get ONLY THIS customer's loans
    $loans = \frontend\models\Loans::find()
        ->where(['customer_id' => $customerId])
        ->orderBy(['loan_id' => SORT_DESC])
        ->all();

    // FIX: correct counts using SAME customer_id
    $totalLoans = count($loans);

    $pendingLoans = \frontend\models\Loans::find()
        ->where(['customer_id' => $customerId, 'status' => 'Pending'])
        ->count();

    $approvedLoans = \frontend\models\Loans::find()
        ->where(['customer_id' => $customerId, 'status' => 'Approved'])
        ->count();

    $rejectedLoans = \frontend\models\Loans::find()
        ->where(['customer_id' => $customerId, 'status' => 'Rejected'])
        ->count();

    return $this->render('user-dashboard', [
        'totalLoans' => $totalLoans,
        'pendingLoans' => $pendingLoans,
        'approvedLoans' => $approvedLoans,
        'rejectedLoans' => $rejectedLoans,
        'loans' => $loans,
        'name' => $user->username,
    ]);
}
    /* =========================
     * ROLE CHECK
     * ========================= */
    private function checkRole(string $role): void
{
    $user = Yii::$app->user;

    if ($user->isGuest || !$user->identity) {
        throw new ForbiddenHttpException('Access denied');
    }

    $userRole = $user->identity->role ?? null;

    if ($userRole !== $role) {
        throw new ForbiddenHttpException('Access denied');
    }
}
    /* =========================
     * LOGOUT
     * ========================= */
    public function actionLogout(): Response
    {
        Yii::$app->user->logout();
        return $this->goHome();
    }

    /* =========================
     * CONTACT
     * ========================= */
    public function actionContact(): string|Response
    {
        $model = new ContactForm();

        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            $model->sendEmail(
                $this->mailer,
                Yii::$app->params['adminEmail'],
                Yii::$app->params['senderEmail'],
                Yii::$app->params['senderName'],
            );

            Yii::$app->session->setFlash('success', 'Message sent.');
            return $this->refresh();
        }

        return $this->render('contact', ['model' => $model]);
    }

    public function actionAbout(): string
    {
        return $this->render('about');
    }

    /* =========================
     * AUTH HELPERS (KEEP CLEAN)
     * ========================= */

    public function actionSignup(): string|Response
    {
        $model = new SignupForm();

        if ($model->load(Yii::$app->request->post()) && $model->signup(
            $this->mailer,
            Yii::$app->params['supportEmail'],
            Yii::$app->name
        )) {
            Yii::$app->session->setFlash('success', 'Check email for verification.');
            return $this->goHome();
        }

        return $this->render('signup', ['model' => $model]);
    }

    public function actionRequestPasswordReset(): string|Response
    {
        $model = new PasswordResetRequestForm();

        if ($model->load(Yii::$app->request->post()) && $model->sendEmail(
            $this->mailer,
            Yii::$app->params['supportEmail'],
            Yii::$app->name
        )) {
            Yii::$app->session->setFlash('success', 'Check your email.');
            return $this->goHome();
        }

        return $this->render('requestPasswordResetToken', ['model' => $model]);
    }

    public function actionResetPassword(string $token): string|Response
    {
        try {
            $model = new ResetPasswordForm($token);
        } catch (InvalidArgumentException $e) {
            throw new BadRequestHttpException($e->getMessage());
        }

        if ($model->load(Yii::$app->request->post()) && $model->resetPassword()) {
            Yii::$app->session->setFlash('success', 'Password updated.');
            return $this->goHome();
        }

        return $this->render('resetPassword', ['model' => $model]);
    }

    public function actionVerifyEmail(string $token): Response
    {
        try {
            $model = new VerifyEmailForm($token);
        } catch (InvalidArgumentException $e) {
            throw new BadRequestHttpException($e->getMessage());
        }

        Yii::$app->session->setFlash(
            $model->verifyEmail() ? 'success' : 'error',
            $model->verifyEmail() ? 'Email verified!' : 'Invalid token.'
        );

        return $this->goHome();
    }

    public function actionTestRole()
{
    echo 'Logged in: ' . Yii::$app->user->identity->username . '<br>';
    echo 'Role: ' . Yii::$app->user->identity->role;
    exit;
}

public function actionUserDashboard()
{
    var_dump(Yii::$app->user->identity);
    exit;
}

public function actionDebugIdentity()
{
    echo Yii::$app->user->identityClass;
    exit;
}

public function actionResetPasswordFix()
{
    $user = \common\models\User::findOne(['username' => 'George Mbega']);

    if (!$user) {
        return 'User not found';
    }

    $user->setPassword('george123#');
    $user->generateAuthKey();

    if ($user->save()) {
        return 'Password updated successfully';
    }

    return 'Failed to update password';
}

public function actionDashboard()
{
    $role = Yii::$app->user->identity->role;

    return match ($role) {
        'admin' => $this->redirect(['site/admin-dashboard']),
        'staff' => $this->redirect(['site/staff-dashboard']),
        'customer' => $this->redirect(['site/customer-dashboard']),
        default => $this->goHome(),
    };
}

}