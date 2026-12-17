<?php
require_once 'app/lib/trigger.php';
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>PHP-Module B2</title>
    <link rel="icon" href="images/logo/favicon.png" type="image/png">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <div class="title-row">
            <img class="logo" src="images/logo/logo.png" alt="">
            <h1>PHP module B2</h1>
        </div>
        <nav aria-label="Controller-menu">
            <a href="?controller=home">Home</a>
            <a href="?controller=fruits_index">>> Alle fruitsoorten<<</a>
            <a href="?controller=about">Over de opleiding</a>
            <a href="?controller=contact">Contact</a>
        </nav>
    </header>
    <main>
        <article>
            <?php include $path; ?>
        </article>
    </main>
    <footer>
        <p>SSchool demo (c) <?= date('Y') ?></p>
    </footer>
</body>
</html>
