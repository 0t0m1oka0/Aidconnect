<?php
require_once __DIR__ . '/functions.php';
require_admin();
$current_admin_page = basename($_SERVER['PHP_SELF']);
$admin_titles = [
    'index.php' => 'Panou general',
    'opportunities.php' => 'Oportunități IT',
    'organizations.php' => 'Organizații & Personal',
    'guides.php' => 'Ghiduri PDF',
    'users.php' => 'Utilizatori',
    'applications.php' => 'Aplicări',
    'messages.php' => 'Mesaje'
];
$admin_title = $admin_titles[$current_admin_page] ?? 'Administrare';
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#07110d">
    <title><?= h($admin_title) ?> - AidConnect Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="admin-body">
<div class="admin-shell">
    <aside class="admin-sidebar">
        <a class="admin-sidebar-brand" href="index.php">
            <img src="../assets/img/iconita_.png" alt="AidConnect logo">
            <span><b>Aid</b>Connect<small>ADMIN PANEL</small></span>
        </a>

        <div class="admin-sidebar-section">Administrare</div>
        <nav class="admin-menu" aria-label="Meniu administrare">
            <a class="<?= active_link('index.php') ?>" href="index.php"><span class="admin-menu-icon">▦</span><span>Dashboard</span></a>
            <a class="<?= active_link('opportunities.php') ?>" href="opportunities.php"><span class="admin-menu-icon">⌁</span><span>Oportunități IT</span></a>
            <a class="<?= active_link('organizations.php') ?>" href="organizations.php"><span class="admin-menu-icon">◉</span><span>Organizații</span></a>
            <a class="<?= active_link('guides.php') ?>" href="guides.php"><span class="admin-menu-icon">▤</span><span>Ghiduri PDF</span></a>
            <a class="<?= active_link('users.php') ?>" href="users.php"><span class="admin-menu-icon">♙</span><span>Utilizatori</span></a>
            <a class="<?= active_link('applications.php') ?>" href="applications.php"><span class="admin-menu-icon">✓</span><span>Aplicări</span></a>
            <a class="<?= active_link('messages.php') ?>" href="messages.php"><span class="admin-menu-icon">✉</span><span>Mesaje</span></a>
        </nav>

        <div class="admin-sidebar-bottom">
            <a href="../index.php"><span class="admin-menu-icon">↗</span><span>Deschide site-ul</span></a>
            <a href="../logout.php"><span class="admin-menu-icon">⇥</span><span>Ieșire</span></a>
        </div>
    </aside>

    <section class="admin-workspace">
        <header class="admin-topbar">
            <div>
                <span class="admin-topbar-kicker">AidConnect / administrare IT</span>
                <h1><?= h($admin_title) ?></h1>
            </div>
            <div class="admin-topbar-user">
                <span class="status-dot"></span>
                <div><b><?= h(user_name()) ?></b><small>Administrator</small></div>
            </div>
        </header>
        <main class="admin-main">
            <?php show_message(); ?>
