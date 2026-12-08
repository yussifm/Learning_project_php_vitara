<?php
/*
|--------------------------------------------------------------------------
| Document Head Partial (views/partials/head.php)
|--------------------------------------------------------------------------
| Shared HTML <head> and opening <body> wrapper included at the top of
| every page so fonts and CSS only need to be configured in one place.
*/
?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php // <?= ... ? > is PHP's short echo tag; e() escapes $heading to prevent XSS. ?>
    <title><?= e($heading ?? 'Shelfmark') ?> — Shelfmark</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500&family=Newsreader:ital,opsz,wght@0,6..72,400;0,6..72,500;0,6..72,600;1,6..72,400&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/assets/style.css">
</head>
<body>
<?php // Include the sticky top navigation bar partial on every page. ?>
<?php require base_path('views/partials/nav.php'); ?>
<main class="main-content">
