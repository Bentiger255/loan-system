<?php

use yii\helpers\Html;
use frontend\models\Loans;

/** @var $name string */
/** @var $totalLoans int */
/** @var $pendingLoans int */
/** @var $approvedLoans int */
/** @var $rejectedLoans int */
/** @var $loans array */

?>

<div class="container mt-4">

    <!-- WELCOME SECTION -->
    <div class="mb-4">
        <h3>Welcome, <?= Html::encode($name) ?> 👋</h3>
        <p>Thank you for choosing us. Manage your loan applications below.</p>
    </div>

    <!-- DASHBOARD CARDS -->
    <div class="row">

        <div class="col-md-3 mb-3">
            <div class="card shadow text-center p-3">
                <h2><?= $totalLoans ?></h2>
                <p>Total Loans</p>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card shadow text-center p-3">
                <h2><?= $pendingLoans ?></h2>
                <p>Pending</p>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card shadow text-center p-3">
                <h2><?= $approvedLoans ?></h2>
                <p>Approved</p>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card shadow text-center p-3">
                <h2><?= $rejectedLoans ?></h2>
                <p>Rejected</p>
            </div>
        </div>

    </div>

    <!-- LOANS TABLE -->
    <div class="card mt-4 shadow">

        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">My Loan Applications</h5>
        </div>

        <div class="card-body p-0">

            <table class="table table-striped mb-0">

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Application Date</th>
                    </tr>
                </thead>

                <tbody>

                <?php if (!empty($loans)): ?>

                    <?php foreach ($loans as $loan): ?>
                        <tr>
                            <td><?= $loan->loan_id ?></td>
                            <td><?= number_format($loan->amount, 2) ?></td>

                            <!-- FIXED STATUS LOGIC -->
                            <td>
                                <?php
$status = $loan->status;

if ($status === 'Pending') {
    echo '<span class="badge bg-warning text-dark">Pending</span>';

} elseif ($status === 'Approved') {
    echo '<span class="badge bg-success">Approved</span>';

} elseif ($status === 'Rejected') {
    echo '<span class="badge bg-danger">Rejected</span>';

} else {
    echo '<span class="badge bg-secondary">' . htmlspecialchars($status) . '</span>';
}
?>
                            </td>

                            <td>
                                <?= $loan->application_date ?: '-' ?>
                            </td>

                        </tr>
                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="4" class="text-center text-muted p-4">
                            No loan applications found yet.
                        </td>
                    </tr>

                <?php endif; ?>

                </tbody>

            </table>

        </div>
    </div>

    <!-- APPLY BUTTON -->
    <div class="text-center mt-4">
        <?= Html::a('APPLY FOR LOAN', ['loans/create'], [
            'class' => 'btn btn-success btn-lg'
        ]) ?>
    </div>

</div>