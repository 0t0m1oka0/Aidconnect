<?php require '../includes/config.php'; require '../includes/functions.php'; ?>
<?php
require_admin();
if(isset($_GET['status'], $_GET['id'])){ $allowed=['sent','reviewed','accepted','rejected']; if(in_array($_GET['status'],$allowed)){ $pdo->prepare('UPDATE applications SET status=? WHERE id=?')->execute([$_GET['status'],(int)$_GET['id']]); set_message('Statusul aplicării a fost modificat.'); } redirect('applications.php'); }
if(isset($_GET['delete'])){ $pdo->prepare('DELETE FROM applications WHERE id=?')->execute([(int)$_GET['delete']]); set_message('Aplicarea a fost ștearsă.'); redirect('applications.php'); }
$items=$pdo->query("SELECT a.*, u.name, u.email, o.title FROM applications a JOIN users u ON a.user_id=u.id JOIN opportunities o ON a.opportunity_id=o.id ORDER BY a.created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<?php include '../includes/admin_header.php'; ?>
<h1 class="page-title">Gestionare aplicări</h1><br>
<div class="table-wrap"><table><tr><th>ID</th><th>Utilizator</th><th>Oportunitate</th><th>Mesaj</th><th>Status</th><th>Acțiuni</th></tr><?php foreach($items as $a): ?><tr><td><?= $a['id'] ?></td><td><?= h($a['name']) ?><br><span class="small"><?= h($a['email']) ?></span></td><td><?= h($a['title']) ?></td><td><?= nl2br(h($a['message'])) ?></td><td><span class="badge <?= h($a['status']) ?>"><?= h($a['status']) ?></span></td><td><a class="btn btn-light" href="?id=<?= $a['id'] ?>&status=reviewed">Review</a> <a class="btn btn-blue" href="?id=<?= $a['id'] ?>&status=accepted">Acceptă</a> <a class="btn btn-orange" href="?id=<?= $a['id'] ?>&status=rejected">Respinge</a> <a class="btn btn-danger" onclick="return confirmDelete()" href="?delete=<?= $a['id'] ?>">Șterge</a></td></tr><?php endforeach; ?></table></div>
<?php include '../includes/admin_footer.php'; ?>
