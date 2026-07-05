<?php

use yii\helpers\Html;

$this->title = 'Apply for Loan';
?>

<div class="container mt-4">

    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h3 class="mb-0">
                Apply for a Loan
            </h3>
        </div>

        <div class="card-body">

            <p class="text-muted">
                Complete the form below to submit your loan application.
                Your application will be reviewed by our staff before approval.
            </p>

            <?= $this->render('_form', [
                'model' => $model,
            ]) ?>

        </div>
    </div>

</div>