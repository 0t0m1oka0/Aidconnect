<?php require 'includes/config.php'; require 'includes/functions.php'; ?>
<?php
$guides = $pdo->query('SELECT * FROM guides ORDER BY created_at DESC')->fetchAll(PDO::FETCH_ASSOC);
?>
<?php include 'includes/header.php'; ?>
<div class="section-head"><div><h1 class="page-title">Ghid aplicare</h1><p>Sfaturi pentru completarea formularelor, pregătirea CV-ului și scrierea propunerilor.</p></div></div>
<div class="grid">
<?php foreach($guides as $g): ?>
    <div class="card">
        <span class="badge"><?= h($g['category']) ?></span>
        <h3><?= h($g['title']) ?></h3>
        <p><?= h(substr($g['content'], 0, 180)) ?>...</p>
        <div class="card-actions"><a class="btn" href="guide_view.php?id=<?= $g['id'] ?>">Citește</a></div>
    </div>
<?php endforeach; ?>
</div>
<?php include 'includes/footer.php'; ?>
