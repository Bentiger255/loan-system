<?php

use yii\helpers\Html;

?>

<h2>Pending Loans</h2>

<table border="1" cellpadding="10">
    <tr>
        <th>Loan ID</th>
        <th>Customer ID</th>
        <th>Amount</th>
        <th>Status</th>
        <th>Action</th>
    </tr>

    <?php foreach ($loans as $loan): ?>
        <tr>
            <td><?= $loan->loan_id ?></td>
            <td><?= $loan->customer_id ?></td>
            <td><?= $loan->amount ?></td>
            <td><?= $loan->status ?></td>
            <td>
                <?= Html::a('Approve', ['approve', 'id' => $loan->loan_id]) ?>
                |
                <?= Html::a('Reject', ['reject', 'id' => $loan->loan_id]) ?>
            </td>
        </tr>
    <?php endforeach; ?>
</table>