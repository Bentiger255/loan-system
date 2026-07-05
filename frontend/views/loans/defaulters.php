<?php
use frontend\models\Customers;

$this->title = "Defaulters Report";
?>

<h2>Defaulters Report</h2>

<table border="1" cellpadding="10">
<tr>
    <th>Customer</th>
    <th>Loan Amount</th>
    <th>Months Passed</th>
    <th>Expected Payment</th>
    <th>Paid</th>
    <th>Overdue</th>
    <th>Months Overdue</th>
</tr>

<?php foreach ($loans as $loan): ?>

<?php
$customer = Customers::findOne($loan->customer_id);

$monthsPassed = floor(
    (time() - strtotime($loan->application_date)) / (30 * 24 * 60 * 60)
);

$expected = $monthsPassed * $loan->monthly_installment;
$paid = $loan->amount_paid;
$overdue = $expected - $paid;
if ($loan->monthly_installment > 0) {
    $monthsOverdue = floor($overdue / $loan->monthly_installment);
} else {
    $monthsOverdue = 0;
}

if ($overdue <= 0) {
    continue;
}
?>

<tr>
    <td><?= $customer->full_name ?? 'Unknown' ?></td>
    <td><?= $loan->amount ?></td>
    <td><?= $monthsPassed ?></td>
    <td><?= number_format($expected, 2) ?></td>
    <td><?= number_format($paid, 2) ?></td>
    <td style="color:red; font-weight:bold;">
        <?= number_format($overdue, 2) ?>
    </td>
    <td><?= $monthsOverdue ?></td>
</tr>

<?php endforeach; ?>

</table>