<?php
require_once __DIR__ . '/functions.php';
require_admin();
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - AidConnect</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="admin-body">
<header class="admin-header">
    <div class="container admin-nav">
        <a class="brand admin-brand" href="index.php">
            <img src="../assets/img/logo.svg" alt="AidConnect logo">
            <span>Admin Panel</span>
        </a>
        <div class="admin-links">
            <a href="index.php">Dashboard</a>
            <a href="opportunities.php">Oportunități</a>
            <a href="organizations.php">Organizații</a>
            <a href="guides.php">Ghiduri</a>
            <a href="users.php">Utilizatori</a>
            <a href="applications.php">Aplicări</a>
            <a href="messages.php">Mesaje</a>
            <a href="../index.php">Site</a>
            <a href="../logout.php">Ieșire</a>
        </div>
    </div>
</header>
<main class="main container">
<?php show_message(); ?>
