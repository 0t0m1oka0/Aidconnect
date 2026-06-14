<?php
require_once __DIR__ . '/functions.php';
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AidConnect</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="site-header">
    <div class="top-line"></div>
    <nav class="navbar container">
        <a class="brand" href="index.php">
            <img src="assets/img/logo.svg" alt="AidConnect logo">
            <span>Aid<span>Connect</span></span>
        </a>
        <button class="menu-toggle" type="button" onclick="toggleMenu()">☰</button>
        <div class="nav-links" id="navLinks">
            <a class="<?= active_link('index.php') ?>" href="index.php">Home</a>
            <a class="<?= active_link('opportunities.php') ?>" href="opportunities.php">Oportunități</a>
            <a class="<?= active_link('organizations.php') ?>" href="organizations.php">Organizații</a>
            <a class="<?= active_link('guide.php') ?>" href="guide.php">Ghid aplicare</a>
            <a class="<?= active_link('contact.php') ?>" href="contact.php">Contact</a>
            <?php if (is_logged()): ?>
                <a class="<?= active_link('dashboard.php') ?>" href="dashboard.php">Contul meu</a>
                <a class="<?= active_link('my_opportunities.php') ?>" href="my_opportunities.php">Producția mea</a>
                <a class="<?= active_link('received_applications.php') ?>" href="received_applications.php">Aplicări primite</a>
                <a href="logout.php">Ieșire</a>
            <?php else: ?>
                <a class="<?= active_link('login.php') ?>" href="login.php">Login</a>
                <a class="btn-mini" href="register.php">Register</a>
            <?php endif; ?>
        </div>
    </nav>
</header>
<main class="main container">
<?php show_message(); ?>
