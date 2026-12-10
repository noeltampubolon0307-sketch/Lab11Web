<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= Helper::e($pageTitle ?? "Aplikasi") ?> - Aplikasi Modular</title>
    <link rel="stylesheet" href="<?= Helper::e(Helper::asset("css/style.css")) ?>">
</head>
<body>
<header class="topbar">
    <h1>Aplikasi Modular PHP (OOP)</h1>
    <?php if (Auth::check()): ?>
        <span class="whoami"><?= Helper::e(Auth::user()["nama"]) ?> (<?= Helper::e(Auth::user()["role"]) ?>)</span>
    <?php endif; ?>
</header>
<div class="layout">
<?php include __DIR__ . "/sidebar.php"; ?>
<main>
<?= Helper::renderFlash() ?>
