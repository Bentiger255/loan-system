<?php

use yii\helpers\Html;

$this->title = 'Loan Dashboard';
?>

<h1>Loan Dashboard</h1>

<div style="display:flex; gap:20px; margin-top:20px; flex-wrap:wrap;">

    <div style="padding:15px; background:#eee; width:200px;">
        <h3>Total Loans</h3>
        <p><?= $totalLoans ?></p>
    </div>

    <div style="padding:15px; background:#d1e7dd; width:200px;">
        <h3>Active Loans</h3>
        <p><?= $activeLoans ?></p>
    </div>

    <div style="padding:15px; background:#cff4fc; width:200px;">
        <h3>Paid Loans</h3>
        <p><?= $paidLoans ?></p>
    </div>

    <div style="padding:15px; background:#f8d7da; width:200px;">
        <h3>Total Repayments</h3>
        <p><?= $totalRepayments ?></p>
    </div>

</div>