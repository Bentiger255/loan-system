<?php

declare(strict_types=1);

use common\widgets\Alert;
use yii\bootstrap5\Breadcrumbs;
use yii\helpers\Html;

$this->beginPage();
?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>" class="h-100" data-bs-theme="light">

<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <?php $this->registerCsrfMetaTags(); ?>

    <title><?= Html::encode($this->title) ?></title>

    <?php
    \frontend\assets\AppAsset::register($this);
    $this->head();
    ?>
</head>
<body class="d-flex flex-column h-100">

<?php $this->beginBody(); ?>

<!-- NAVBAR START -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">

        <a class="navbar-brand" href="<?= Yii::$app->homeUrl ?>">
            My Application
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#top-nav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="top-nav">

            <?= $this->render('_header') ?>

        </div>

    </div>
</nav>
<!-- NAVBAR END -->

<!-- MAIN CONTENT -->
<main id="main" class="flex-grow-1" role="main">
    <div class="container mt-3">

        <?php if (!empty($this->params['breadcrumbs'])): ?>
            <?= Breadcrumbs::widget([
                'links' => $this->params['breadcrumbs']
            ]) ?>
        <?php endif; ?>

        <?= Alert::widget() ?>

        <?= $content ?>

    </div>
</main>

<!-- FOOTER -->
<?= $this->render('_footer') ?>

<?php $this->endBody(); ?>
</body>
</html>
<?php $this->endPage(); ?>