<?php

use yii\helpers\Url;
use yii\helpers\Html;

$this->title = 'Staff Dashboard';

$months = [];
$values = [];

foreach ($monthlyLoans as $row) {
    $months[] = $row['month'];
    $values[] = $row['total'];
}
?>

<h1 class="mb-4">Staff Dashboard</h1>

<!-- CARDS -->
<div class="row">

    <div class="col-md-3 mb-3">
        <div class="card shadow">
            <div class="card-body text-center">
                <h2><?= $totalCustomers ?></h2>
                <p>Customers</p>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card shadow">
            <div class="card-body text-center">
                <h2><?= $pendingLoansCount ?></h2>
                <p>Pending Loans</p>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card shadow">
            <div class="card-body text-center">
                <h2><?= $approvedLoans ?></h2>
                <p>Approved Loans</p>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card shadow">
            <div class="card-body text-center">
                <h2><?= $totalRepayments ?></h2>
                <p>Repayments</p>
            </div>
        </div>
    </div>

</div>

<!-- QUICK ACTIONS -->
<div class="mt-3 mb-4">

    <a href="<?= Url::to(['loans/index']) ?>" class="btn btn-success">Manage Loans</a>
    <a href="<?= Url::to(['users/index']) ?>" class="btn btn-primary">View Applicants</a>
    <a href="<?= Url::to(['repayments/index']) ?>" class="btn btn-warning">Repayments</a>

</div>


<div class="mb-3">
    <h3 class="fw-bold">Staff Dashboard</h3>
    <p class="text-muted">Pending loan applications waiting for review</p>
</div>

<!-- PENDING LOANS TABLE -->
<div class="card shadow-sm border-0">

    <div class="card-body p-2">

        <table class="table table-sm align-middle">

            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Customer</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>

            <?php if (!empty($pendingLoans)): ?>
                <?php foreach ($pendingLoans as $loan): ?>
                    <tr>

                        <td><?= $loan->loan_id ?></td>

                        <td>
                            <?= Html::encode($loan->customer->name ?? 'Unknown') ?>
                        </td>

                        <td>
                            <?= number_format($loan->amount) ?>
                        </td>

                        <td>
                            <span class="badge bg-warning text-dark">
                                Pending
                            </span>
                        </td>

                        <td>


                            <!-- APPROVE -->
                            <a href="<?= Yii::$app->urlManager->createUrl(['loans/approve', 'id' => $loan->loan_id]) ?>"
                               class="btn btn-sm btn-success">
                                Approve
                            </a>

                            <!-- REJECT -->
                            <a href="<?= Yii::$app->urlManager->createUrl(['loans/reject', 'id' => $loan->loan_id]) ?>"
                               class="btn btn-sm btn-danger">
                                Reject
                            </a>

                        </td>

                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" class="text-center text-muted">
                        No pending loans
                    </td>
                </tr>
            <?php endif; ?>

            </tbody>

        </table>

    </div>
</div>

<!-- CHARTS -->
<div class="row mt-4">

    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-header">
                Loan Status
            </div>

            <div class="card-body">
                <canvas id="loanChart" height="180"></canvas>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header">
                Monthly Loan Trend
            </div>

            <div class="card-body">
                <canvas id="monthlyChart" height="180"></canvas>
            </div>
        </div>
    </div>

</div>

<!-- CHART JS -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
// PIE CHART
new Chart(document.getElementById('loanChart'), {
    type: 'pie',
    data: {
        labels: ['Pending', 'Approved', 'Rejected'],
        datasets: [{
            data: [
                <?= $pendingLoansCount ?>,
                <?= $approvedLoans ?>,
                <?= $rejectedLoans ?>
            ],
            backgroundColor: ['orange', 'green', 'red']
        }]
    }
});

// LINE CHART
new Chart(document.getElementById('monthlyChart'), {
    type: 'line',
    data: {
        labels: <?= json_encode($months) ?>,
        datasets: [{
            label: 'Loans',
            data: <?= json_encode($values) ?>,
            borderColor: 'blue',
            fill: false
        }]
    }
});
</script>