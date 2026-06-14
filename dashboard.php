<?php require 'includes/config.php'; require 'includes/functions.php'; require_login(); ?>
<?php
$uid=(int)$_SESSION['user_id'];
$stmt=$pdo->prepare('SELECT COUNT(*) FROM opportunities WHERE user_id=?');$stmt->execute([$uid]);$my_opps=(int)$stmt->fetchColumn();
$stmt=$pdo->prepare('SELECT COUNT(*) FROM applications WHERE user_id=?');$stmt->execute([$uid]);$my_apps=(int)$stmt->fetchColumn();
$stmt=$pdo->prepare('SELECT COUNT(*) FROM favorites WHERE user_id=?');$stmt->execute([$uid]);$my_favs=(int)$stmt->fetchColumn();

$stmt = $pdo->prepare('
    SELECT COUNT(*) 
    FROM applications a 
    JOIN opportunities o ON a.opportunity_id = o.id 
    WHERE o.user_id = ?
');
$stmt->execute([$uid]);
$received_apps = (int)$stmt->fetchColumn();

$apps=$pdo->prepare("SELECT a.*, o.title FROM applications a JOIN opportunities o ON a.opportunity_id=o.id WHERE a.user_id=? ORDER BY a.created_at DESC LIMIT 5");
$apps->execute([$uid]);
$applications=$apps->fetchAll(PDO::FETCH_ASSOC);
?>
<?php include 'includes/header.php'; ?>
<div class="profile-bar">
    <div><h1>Salut, <?= h(user_name()) ?>!</h1><p class="small">Aici poți gestiona oportunitățile tale, aplicările și salvările.</p></div>
<div>
    <a class="btn" href="my_opportunities.php">Gestionează producția mea</a>
    <a class="btn btn-light" href="received_applications.php">Aplicări primite</a>
</div>
<div class="stats">
    <div class="stat"><strong><?= $my_opps ?></strong><span>Oportunități încărcate</span></div>
    <div class="stat"><strong><?= $my_apps ?></strong><span>Aplicări trimise</span></div>
    <div class="stat"><strong><?= $my_favs ?></strong><span>Oportunități salvate</span></div>
    <div class="stat"><strong><?= $received_apps ?></strong><span>Aplicări primite</span></div>
</div>
<div class="grid-2">
    <div class="card"><h3>Acțiuni rapide</h3><div class="card-actions">
    <a class="btn" href="opportunities.php">Caută oportunități</a>
    <a class="btn btn-light" href="my_opportunities.php">Adaugă producție</a>
    <a class="btn btn-light" href="received_applications.php">Aplicări primite</a>
    <a class="btn btn-light" href="favorites.php">Salvări</a></div></div>
    <div class="card"><h3>Ultimele aplicări</h3>
        <?php if(count($applications)): foreach($applications as $a): ?>
            <p><b><?= h($a['title']) ?></b> — <span class="badge <?= h($a['status']) ?>"><?= h($a['status']) ?></span></p>
        <?php endforeach; else: ?><p>Nu ai aplicări trimise.</p><?php endif; ?>
    </div>
</div>
<?php include 'includes/footer.php'; ?>
