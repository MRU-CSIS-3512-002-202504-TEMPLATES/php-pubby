<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/styles/container.css">
    <link rel="stylesheet" href="/styles/nav.css">
    <?php foreach ($stylesheets as $sheet): ?>
        <link rel="stylesheet" href="/styles/<?= $sheet ?>">
    <?php endforeach ?>
    <title><?= $page_title ?></title>
</head>

<body>
    <a class="home-nav" href="/"><?= url_path_matches("/") ? "" : '🏠 Home' ?></a>

    <div class="container">