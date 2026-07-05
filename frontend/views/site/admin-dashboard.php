<?php
use yii\helpers\Url;
?>

<style>
/* =========================
   FINTECH LIGHT DASHBOARD
========================= */

body {
    background: #f5f7fb;
}

.dashboard-wrapper {
    font-size: 13px; /* SMALL FONT FOR FULL PAGE FIT */
}

/* Cards */
.kpi-card {
    background: #fff;
    border: 1px solid #eef0f5;
    border-radius: 10px;
    padding: 12px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.04);
}

.kpi-value {
    font-size: 18px;
    font-weight: 700;
    color: #1f2d3d;
}

.kpi-label {
    font-size: 11px;
    color: #6c757d;
}

/* Accent colors */
.blue { color: #2f6fed; }
.green { color: #20c997; }
.red { color: #ff4d4f; }
.orange { color: #f5a623; }

/* Section title */
.section-title {
    font-size: 13px;
    font-weight: 600;
    margin: 10px 0;
    color: #333;
}

/* clickable cards */
.quick-card {
    transition: 0.2s;
}
.quick-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 18px rgba(0,0,0,0.08);
}
</style>

<div class="dashboard-wrapper" style="text-align: center;">
    <h1 style="font-size: 4rem; font-weight: bold; margin: 0;">ADMIN PANEL</h1>
</div>    

<!-- ================= KPI ROW ================= -->
<div class="row g-2 mb-3">

    <div class="col-md-3">
        <div class="kpi-card">
            <div class="kpi-value"><?= $totalCustomers ?></div>
            <div class="kpi-label">Customers</div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="kpi-card">
            <div class="kpi-value"><?= $totalLoans ?></div>
            <div class="kpi-label">Total Loans</div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="kpi-card">
            <div class="kpi-value green"><?= $approvalRate ?? 0 ?>%</div>
            <div class="kpi-label">Approval Rate</div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="kpi-card">
            <div class="kpi-value red"><?= $defaultRate ?? 0 ?>%</div>
            <div class="kpi-label">Default Rate</div>
        </div>
    </div>

</div>


<!-- ================= FINANCIAL SUMMARY ================= -->
<div class="section-title">Financial Overview</div>

<div class="row g-2 mb-3">

    <div class="col-md-4">
        <div class="kpi-card text-center">
            <div class="kpi-value blue">
                <?= number_format($totalBorrowed ?? 0) ?>
            </div>
            <div class="kpi-label">Total Borrowed</div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="kpi-card text-center">
            <div class="kpi-value green">
                <?= number_format($totalRepaymentAmount ?? 0) ?>
            </div>
            <div class="kpi-label">Total Repaid</div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="kpi-card text-center">
            <div class="kpi-value red">
                <?= number_format($outstandingBalance ?? 0) ?>
            </div>
            <div class="kpi-label">Outstanding</div>
        </div>
    </div>

</div>


<!-- ================= LOAN STATUS ================= -->
<div class="section-title">Loan Pipeline</div>

<div class="row g-2 mb-3">

    <div class="col-md-4">
        <div class="kpi-card text-center">
            <div class="kpi-value orange"><?= $pendingLoans ?></div>
            <div class="kpi-label">Pending</div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="kpi-card text-center">
            <div class="kpi-value green"><?= $approvedLoans ?></div>
            <div class="kpi-label">Approved</div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="kpi-card text-center">
            <div class="kpi-value red"><?= $rejectedLoans ?></div>
            <div class="kpi-label">Rejected</div>
        </div>
    </div>

</div>


<!-- ================= QUICK ACTIONS ================= -->
<div class="section-title">Quick Access</div>

<div class="row g-2 mb-3">

    <div class="col-md-3">
        <a href="<?= Url::to(['loans/index']) ?>" class="text-decoration-none">
            <div class="kpi-card text-center quick-card">
                Loans
            </div>
        </a>
    </div>

    <div class="col-md-3">
        <a href="<?= Url::to(['loans/index', 'status' => 'Pending']) ?>" class="text-decoration-none">
            <div class="kpi-card text-center quick-card">
                Pending
            </div>
        </a>
    </div>

    <div class="col-md-3">
        <a href="<?= Url::to(['customers/index']) ?>" class="text-decoration-none">
            <div class="kpi-card text-center quick-card">
                Customers
            </div>
        </a>
    </div>

    <div class="col-md-3">
        <a href="<?= Url::to(['repayments/index']) ?>" class="text-decoration-none">
            <div class="kpi-card text-center quick-card">
                Repayments
            </div>
        </a>
    </div>

</div>


<!-- ================= CHART AREA ================= -->
<div class="section-title">Analytics</div>

<!-- SMALL FINTECH CHARTS SECTION -->
<div class="row g-3 mt-2">

    <!-- LOAN STATUS CHART -->
    <div class="col-md-6">
        <div class="card shadow-sm border-0 p-2">
            <div class="card-body p-2">

                <h6 class="mb-2 text-muted">Loan Status</h6>

                <div style="height:180px;">
                    <canvas id="loanStatusChart"></canvas>
                </div>

            </div>
        </div>
    </div>

    <!-- LOAN PERFORMANCE CHART -->
    <div class="col-md-6">
        <div class="card shadow-sm border-0 p-2">
            <div class="card-body p-2">

                <h6 class="mb-2 text-muted">Loan Performance</h6>

                <div style="height:180px;">
                    <canvas id="loanPerformanceChart"></canvas>
                </div>

            </div>
        </div>
    </div>

</div>


<!-- ================= ACTIVITY FEED ================= -->
<div class="section-title">Recent Activity</div>

<div class="kpi-card">

    <div class="list-group list-group-flush">

        <?php if (!empty($activities)): ?>
            <?php foreach ($activities as $log): ?>

                <?php
                $url = '#';

                if ($log->entity_type === 'loan') {
                    $url = Url::to(['loans/view', 'id' => $log->entity_id]);
                }

                if ($log->entity_type === 'customer') {
                    $url = Url::to(['customers/view', 'id' => $log->entity_id]);
                }
                ?>

                <a href="<?= $url ?>" class="list-group-item list-group-item-action">

                    <b><?= htmlspecialchars($log->action) ?></b><br>

                    <small class="text-muted">
                        <?= htmlspecialchars($log->description) ?>
                    </small><br>

                    <small class="text-secondary">
                        <?= $log->created_at ?>
                    </small>

                </a>

            <?php endforeach; ?>
        <?php else: ?>
            <div class="text-muted p-2">
                No activity recorded yet
            </div>
        <?php endif; ?>

    </div>

</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function () {

    // ================= LOAN STATUS CHART =================
    const ctx1 = document.getElementById('loanStatusChart');

    if (ctx1) {
        new Chart(ctx1, {
            type: 'doughnut',
            data: {
                labels: ['Pending', 'Approved', 'Rejected'],
                datasets: [{
                    data: [
                        <?= $pendingLoans ?? 0 ?>,
                        <?= $approvedLoans ?? 0 ?>,
                        <?= $rejectedLoans ?? 0 ?>
                    ],
                    backgroundColor: [
                        '#f5a623',
                        '#20c997',
                        '#ff4d4f'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
    }

    // ================= PERFORMANCE CHART =================
    const ctx2 = document.getElementById('loanPerformanceChart');

    if (ctx2) {
        new Chart(ctx2, {
            type: 'bar',
            data: {
                labels: ['Borrowed', 'Repaid', 'Outstanding'],
                datasets: [{
                    label: 'Amount',
                    data: [
                        <?= $totalBorrowed ?? 0 ?>,
                        <?= $totalRepaymentAmount ?? 0 ?>,
                        <?= $outstandingBalance ?? 0 ?>
                    ],
                    backgroundColor: [
                        '#2f6fed',
                        '#20c997',
                        '#ff4d4f'
                    ]
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });
    }

});
</script>