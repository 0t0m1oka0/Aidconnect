<?php require 'includes/config.php'; require 'includes/functions.php'; ?>
<?php
$params=[];
$where='';
if(!empty($_GET['search'])){
    $where='WHERE name LIKE ? OR type LIKE ? OR country LIKE ? OR description LIKE ?';
    $key='%'.trim($_GET['search']).'%';
    $params=[$key,$key,$key,$key];
}
$stmt=$pdo->prepare("SELECT * FROM organizations $where ORDER BY name");
$stmt->execute($params);
$organizations=$stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<?php include 'includes/header.php'; ?>
<div class="section-head"><div><h1 class="page-title">Organizații</h1><p>Instituții, ONG-uri și finanțatori relevanți pentru oportunități internaționale.</p></div></div>
<form method="GET" class="filter-box"><div class="filter-grid"><input type="text" name="search" value="<?= h($_GET['search'] ?? '') ?>" placeholder="Caută organizație, țară sau tip"><button class="btn" type="submit">Caută</button></div></form>
<div class="grid">
<?php foreach($organizations as $org): ?>
    <div class="card">
        <span class="badge"><?= h($org['type']) ?></span>
        <h3><?= h($org['name']) ?></h3>
        <p><?= h($org['description']) ?></p>
        <div class="meta"><span><b>Țară:</b> <?= h($org['country']) ?></span><span><b>Email:</b> <?= h($org['email']) ?></span></div>
        <?php if(!empty($org['website'])): ?><a class="btn btn-light" href="<?= h($org['website']) ?>" target="_blank">Website</a><?php endif; ?>
    </div>
<?php endforeach; ?>
</div>
<?php include 'includes/footer.php'; ?>
