<?php
require_once __DIR__ . '/functions.php';
$current_page = basename($_SERVER['PHP_SELF']);
$page_class = 'page-' . preg_replace('/[^a-z0-9]+/i', '-', pathinfo($current_page, PATHINFO_FILENAME));
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#07110d">
    <title>AidConnect</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="<?= h($page_class) ?>">
<header class="site-header">
    <div class="top-line"></div>
    <nav class="navbar container">
        <a class="brand" href="index.php" aria-label="AidConnect home">
            <img src="assets/img/iconita_.png" alt="AidConnect logo">
            <span>Aid<span>Connect</span></span>
        </a>
        <button class="menu-toggle" type="button" onclick="toggleMenu()" aria-label="Deschide meniul">☰</button>
        <div class="nav-links" id="navLinks">
            <a class="<?= active_link('index.php') ?>" href="index.php">Home</a>
            <a class="<?= active_link('opportunities.php') ?>" href="opportunities.php">Oportunități</a>
            <a class="<?= active_link('organizations.php') ?>" href="organizations.php">Organizații</a>
            <a class="<?= active_link('guide.php') ?>" href="guide.php">Ghid aplicare</a>
            <a class="<?= active_link('contact.php') ?>" href="contact.php">Contact</a>
            <?php if (is_logged()): ?>
                <a class="<?= active_link('dashboard.php') ?>" href="dashboard.php">Contul meu</a>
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
