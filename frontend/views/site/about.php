<?php

use yii\helpers\Html;

$this->title = 'ABOUT US';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="site-about container mt-5">

    <div class="text-center mb-5">
        <h1><?= Html::encode($this->title) ?></h1>
        <hr style="width:80px;margin:auto;">
    </div>

    <!-- OVERVIEW -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h3>OVERVIEW</h3>

            <p>
                The Loan Management System is a web-based platform designed to
                streamline loan application, approval, and repayment processes.
                The system enables customers, staff, and administrators to manage
                loan-related activities efficiently through a centralized and secure environment.
            </p>
        </div>
    </div>

    <!-- PURPOSE -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h3>PURPOSE</h3>

            <p>
                The purpose of this system is to improve loan processing,
                enhance record management, increase transparency,
                and provide efficient financial service delivery through digital technology.
            </p>
        </div>
    </div>

    <!-- VISION & MISSION -->
    <div class="row mb-4">

        <div class="col-md-6">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h3>VOUR VISION</h3>

                    <p>
                        To provide a reliable and efficient loan management platform
                        that supports transparent and accountable financial services.
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h3>OUR MISSION</h3>

                    <p>
                        To simplify loan management processes through technology while
                        ensuring security, accessibility, and operational efficiency.
                    </p>
                </div>
            </div>
        </div>

    </div>

    <!-- SYSTEM INFORMATION -->
    <div class="card shadow-sm">
        <div class="card-body">

            <h3>SYSTEM INFORMATION</h3>

            <table class="table table-borderless mt-3">

                <tr>
                    <th width="30%">Created By</th>
                    <td>Benjamin George</td>
                </tr>

                <tr>
                    <th>System</th>
                    <td>Loan Management System</td>
                </tr>

                <tr>
                    <th>Version</th>
                    <td>1.0</td>
                </tr>

            </table>

        </div>
    </div>

</div>