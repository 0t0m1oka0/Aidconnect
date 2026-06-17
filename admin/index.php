<?php require '../includes/config.php'; require '../includes/functions.php'; ?>
<?php include '../includes/admin_header.php'; ?>
<?php
$pending=(int)$pdo->query("SELECT COUNT(*) FROM opportunities WHERE status='pending'")->fetchColumn();
$pending_orgs=(int)$pdo->query("SELECT COUNT(*) FROM organizations WHERE status='pending'")->fetchColumn();
$newmsg=(int)$pdo->query("SELECT COUNT(*) FROM contact_messages WHERE status='new'")->fetchColumn();
$appsent=(int)$pdo->query("SELECT COUNT(*) FROM applications WHERE status='sent'")->fetchColumn();
?>
<h1 class="page-title">Dashboard Admin</h1><br>
<div class="stats">
    <div class="stat"><strong><?= count_table($pdo,'opportunities') ?></strong><span>Oportunități total</span></div>
    <div class="stat"><strong><?= $pending ?></strong><span>Oportunități în așteptare</span></div>
    <div class="stat"><strong><?= $pending_orgs ?></strong><span>Organizații / Personal în așteptare</span></div>
    <div class="stat"><strong><?= $newmsg ?></strong><span>Mesaje noi</span></div>
</div>
<div class="grid-2">
    <div class="card"><h3>Administrare conținut</h3><p>Gestionează oportunități, organizații și ghiduri.</p><div class="card-actions"><a class="btn" href="opportunities.php">Oportunități</a><a class="btn btn-light" href="organizations.php">Organizații</a><a class="btn btn-light" href="guides.php">Ghiduri</a></div></div>
    <div class="card"><h3>Monitorizare</h3><p>Verifică utilizatori, mesaje și aplicări.</p><div class="card-actions"><a class="btn" href="users.php">Utilizatori</a><a class="btn btn-light" href="applications.php">Aplicări (<?= $appsent ?>)</a><a class="btn btn-light" href="messages.php">Mesaje</a></div></div>
</div>
<?php include '../includes/admin_footer.php'; ?>
