<?php require 'includes/config.php'; require 'includes/functions.php'; ?>
<?php
$id=(int)($_GET['id'] ?? 0);
$stmt=$pdo->prepare('SELECT * FROM guides WHERE id=?');
$stmt->execute([$id]);
$g=$stmt->fetch(PDO::FETCH_ASSOC);
if(!$g){ set_message('Ghidul nu a fost găsit.', 'error'); redirect('guide.php'); }
?>
<?php include 'includes/header.php'; ?>
<div class="card">
    <span class="badge"><?= h($g['category']) ?></span>
    <h1><?= h($g['title']) ?></h1><br>
    <p><?= nl2br(h($g['content'])) ?></p><br>
    <a class="btn btn-light" href="guide.php">Înapoi la ghiduri</a>
</div>
<?php include 'includes/footer.php'; ?>
