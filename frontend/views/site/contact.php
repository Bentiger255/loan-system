<?php

use yii\helpers\Html;

$this->title = 'Contact Us';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="site-contact container mt-5">

    <div class="text-center mb-5">
        <h1><?= Html::encode($this->title) ?></h1>
        <hr style="width:80px; margin:auto;">
        <p class="text-muted">
            Get in touch with us through the contact details below.
        </p>
    </div>

    <div class="row justify-content-center">

        <div class="col-md-8">

            <div class="card shadow-sm">
                <div class="card-body p-4">

                    <table class="table table-borderless">

                        <tr>
                            <th width="30%">Phone</th>
                            <td>+255 XXX XXX XXX</td>
                        </tr>

                        <tr>
                            <th>Email</th>
                            <td>support@loansystem.com</td>
                        </tr>

                        <tr>
                            <th>Address</th>
                            <td>Dar es Salaam, Tanzania</td>
                        </tr>

                        <tr>
                            <th>Working Hours</th>
                            <td>
                                Monday - Friday<br>
                                08:00 AM - 05:00 PM
                            </td>
                        </tr>

                    </table>

                </div>
            </div>

        </div>

    </div>

</div>