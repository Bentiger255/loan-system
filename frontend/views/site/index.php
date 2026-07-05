<?php
use yii\helpers\Html;
?>

<div class="site-index">

    <!-- HERO SECTION -->
    <div class="hero-box text-center p-5 rounded shadow-sm">

        <h1 class="display-5 fw-bold">
            Welcome to Loan Management System
        </h1>

        <p class="lead mt-3 text-muted">
            Fast, secure and reliable loan application platform for customers and financial staff.
        </p>

        <div class="mt-4">

            <?= Html::a('Create Account', ['site/signup'], [
                'class' => 'btn btn-outline-dark btn-lg'
            ]) ?>

            <?= Html::a('Login', ['site/login'], [
                'class' => 'btn btn-primary btn-lg me-2'
            ]) ?>

        </div>

    </div>

    <!-- FEATURES SECTION -->
    <div class="row text-center mt-5">

        <div class="col-md-4">
            <div class="card modern-card shadow-sm p-4">
                <h4> Fast Approval</h4>
                <p>Loan applications are processed quickly by our system.</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card modern-card shadow-sm p-4">
                <h4> Secure System</h4>
                <p>Your data and financial records are fully protected.</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card modern-card shadow-sm p-4">
                <h4> Easy Tracking</h4>
                <p>Track your loan status anytime from your dashboard.</p>
            </div>
        </div>

    </div>

   <!-- HOW IT WORKS (MODERN STEP DESIGN) -->
<div class="mt-5 p-5 bg-white rounded shadow-sm">

    <h2 class="text-center mb-5 fw-bold">How It Works</h2>

    <div class="row text-center g-4">

        <!-- STEP 1 -->
        <div class="col-md-3">
            <div class="p-4 border rounded shadow-sm h-100 step-card">
                <div class="step-number mb-3">1</div>
                <h5>Create Account</h5>
                <p class="text-muted">Register using your personal details and verify your account.</p>
            </div>
        </div>

        <!-- STEP 2 -->
        <div class="col-md-3">
            <div class="p-4 border rounded shadow-sm h-100 step-card">
                <div class="step-number mb-3">2</div>
                <h5>Apply for Loan</h5>
                <p class="text-muted">Choose loan type, enter amount and duration.</p>
            </div>
        </div>

        <!-- STEP 3 -->
        <div class="col-md-3">
            <div class="p-4 border rounded shadow-sm h-100 step-card">
                <div class="step-number mb-3">3</div>
                <h5>Approval Process</h5>
                <p class="text-muted">Staff reviews your application and approves or rejects.</p>
            </div>
        </div>

        <!-- STEP 4 -->
        <div class="col-md-3">
            <div class="p-4 border rounded shadow-sm h-100 step-card">
                <div class="step-number mb-3">4</div>
                <h5>Receive Funds</h5>
                <p class="text-muted">Approved loans are disbursed and tracked in dashboard.</p>
            </div>
        </div>

    </div>
</div>

<!-- SMALL CSS STYLE -->
<style>
.step-card {
    transition: 0.3s;
    border: 1px solid #eee;
}

.step-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
}

.step-number {
    width: 45px;
    height: 45px;
    margin: 0 auto;
    border-radius: 50%;
    background: #0d6efd;
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
}

/* HERO IMPROVEMENT */
.hero-box {
    background: linear-gradient(135deg, #f8fafc, #e2e8f0);
    border: 1px solid #e5e7eb;
}

/* MODERN CARDS */
.modern-card {
    border: none;
    border-radius: 12px;
    transition: 0.3s ease;
    background: #ffffff;
}

.modern-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.08);
}

/* HOW IT WORKS */
.how-it-works {
    background: #f9fafb;
    border: 1px solid #eee;
}

.clean-list {
    list-style: none;
    padding: 0;
    font-size: 16px;
}

.clean-list li {
    padding: 8px 0;
    border-bottom: 1px solid #eee;
}

/* BUTTON SPACING FIX */
.btn {
    border-radius: 10px;
}

</style>