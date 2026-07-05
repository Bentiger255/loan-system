<h2>Loan Payment Receipt</h2>

<hr>

<p><strong>Receipt No:</strong> RPT-<?= $repayment->repayment_id ?></p>

<p><strong>Customer:</strong> <?= $customer->full_name ?></p>

<p><strong>Loan ID:</strong> <?= $loan->loan_id ?></p>

<p><strong>Amount Paid:</strong> <?= $repayment->amount_paid ?></p>

<p><strong>Payment Date:</strong> <?= $repayment->payment_date ?></p>

<p><strong>Remaining Balance:</strong> <?= $balance ?></p>

<hr>

<p><strong>Status:</strong> 
<?php if ($balance <= 0): ?>
    PAID
<?php else: ?>
    PARTIAL
<?php endif; ?>
</p>

<hr>

<button onclick="window.print()">Print Receipt</button>