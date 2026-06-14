<?php require '../includes/config.php'; require '../includes/functions.php'; ?>
<?php
require_admin();
if(isset($_GET['read'])){ $pdo->prepare("UPDATE contact_messages SET status='read' WHERE id=?")->execute([(int)$_GET['read']]); set_message('Mesaj marcat ca citit.'); redirect('messages.php'); }
if(isset($_GET['close'])){ $pdo->prepare("UPDATE contact_messages SET status='closed' WHERE id=?")->execute([(int)$_GET['close']]); set_message('Mesaj închis.'); redirect('messages.php'); }
if(isset($_GET['delete'])){ $pdo->prepare('DELETE FROM contact_messages WHERE id=?')->execute([(int)$_GET['delete']]); set_message('Mesaj șters.'); redirect('messages.php'); }
$items=$pdo->query('SELECT * FROM contact_messages ORDER BY created_at DESC')->fetchAll(PDO::FETCH_ASSOC);
?>
<?php include '../includes/admin_header.php'; ?>
<h1 class="page-title">Mesaje contact</h1><br>
<div class="table-wrap"><table><tr><th>ID</th><th>Nume</th><th>Email</th><th>Subiect</th><th>Mesaj</th><th>Status</th><th>Acțiuni</th></tr><?php foreach($items as $m): ?><tr><td><?= $m['id'] ?></td><td><?= h($m['name']) ?></td><td><?= h($m['email']) ?></td><td><?= h($m['subject']) ?></td><td><?= nl2br(h($m['message'])) ?></td><td><span class="badge <?= $m['status']=='new'?'pending':'approved' ?>"><?= h($m['status']) ?></span></td><td><a class="btn btn-light" href="?read=<?= $m['id'] ?>">Citit</a> <a class="btn btn-orange" href="?close=<?= $m['id'] ?>">Închide</a> <a class="btn btn-danger" onclick="return confirmDelete()" href="?delete=<?= $m['id'] ?>">Șterge</a></td></tr><?php endforeach; ?></table></div>
<?php include '../includes/admin_footer.php'; ?>
