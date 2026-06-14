<?php require 'includes/config.php'; require 'includes/functions.php'; require_login(); ?>
<?php
$uid=(int)$_SESSION['user_id'];
$stmt=$pdo->prepare("SELECT f.id AS fav_id, o.*, c.name AS category FROM favorites f JOIN opportunities o ON f.opportunity_id=o.id JOIN categories c ON o.category_id=c.id WHERE f.user_id=? ORDER BY f.created_at DESC");
$stmt->execute([$uid]);
$items=$stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<?php include 'includes/header.php'; ?>
<h1 class="page-title">Oportunități salvate</h1><br>
<div class="grid">
<?php foreach($items as $o): ?><div class="card"><span class="badge"><?= h($o['category']) ?></span><h3><?= h($o['title']) ?></h3><p><?= h(substr($o['description'],0,140)) ?>...</p><div class="card-actions"><a class="btn" href="opportunity.php?id=<?= $o['id'] ?>">Detalii</a><a class="btn btn-light" href="save_opportunity.php?id=<?= $o['id'] ?>">Elimină</a></div></div><?php endforeach; ?>
</div>
<?php if(count($items)==0): ?><div class="card"><p>Nu ai oportunități salvate.</p></div><?php endif; ?>
<?php include 'includes/footer.php'; ?>
