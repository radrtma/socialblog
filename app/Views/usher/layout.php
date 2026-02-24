<!DOCTYPE html>
<html lang="en">
<head>
    <?= $this->include('App\Views\usher\partials\head') ?>
</head>
<body>
    <?= $this->include('App\Views\usher\partials\menu') ?>

    <div class="content-wrapper">
        <?= $this->renderSection('content') ?>
    </div>

    <?= $this->include('App\Views\usher\partials\footer') ?>
</body>
</html>
