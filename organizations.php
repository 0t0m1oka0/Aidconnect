<?php require 'includes/config.php'; require 'includes/functions.php'; ?>
<?php
$params=[];
$where="WHERE status='approved'";
if(!empty($_GET['search'])){
    $where .= ' AND (name LIKE ? OR type LIKE ? OR country LIKE ? OR description LIKE ?)';
    $key='%'.trim($_GET['search']).'%';
    $params=[$key,$key,$key,$key];
}

$stmt = $pdo->prepare("
    SELECT *
    FROM organizations
    $where
    ORDER BY name
    LIMIT 6
");
$stmt->execute($params);
$organizations=$stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<?php include 'includes/header.php'; ?>
<section class="page-hero showcase-hero showcase-hero-organizations">
    <div class="showcase-hero-inner">
        <div class="showcase-hero-copy">
            <span class="showcase-kicker">Parteneri și resurse</span>
            <h1>Organizații & Personal</h1>
            <p>Descoperă companii IT, comunități, hub-uri, finanțatori și persoane<br>care oferă mentorat, proiecte sau colaborări tehnologice.</p>

            <div class="showcase-badges">
                <span class="showcase-badge"><b><?= count($organizations) ?></b> organizații</span>
                <span class="showcase-badge"><b>IT</b> parteneri</span>
                <span class="showcase-badge"><b>1</b> tip Personal</span>
            </div>
        </div>

        <div class="showcase-character showcase-character-organizations">
            <img src="assets/img/Organizatii2.png" alt="Mascota AidConnect pentru organizații">
        </div>
    </div>
</section>

<div class="section-head">
    <div><span class="page-kicker">catalog</span><h2>Companii, comunități și persoane verificate</h2><p>Caută după denumire, țară sau tip.</p></div>
    <?php if(is_logged()): ?><a class="btn" href="my_organizations.php">Adaugă companie sau profil Personal</a><?php endif; ?>
</div>
<form method="GET" class="filter-box"><div class="filter-grid"><input type="text" name="search" value="<?= h($_GET['search'] ?? '') ?>" placeholder="Caută companie, persoană, țară sau tip"><button class="btn" type="submit">Caută</button></div></form>
<div class="grid">
<?php foreach($organizations as $org): ?>
    <div class="card feature-card">
        <div>
            <span class="badge"><?= h($org['type']) ?></span>
            <h3><?= h($org['name']) ?></h3>
            <p><?= h($org['description']) ?></p>
        </div>
        <div>
            <div class="meta"><span><b>Țară:</b> <?= h($org['country']) ?></span><span><b>Email:</b> <?= h($org['email']) ?></span></div>
            <?php if(!empty($org['website'])): ?><a class="btn btn-light" href="<?= h($org['website']) ?>" target="_blank">Website</a><?php endif; ?>
        </div>
    </div>
<?php endforeach; ?>
</div>
<?php if(count($organizations)==0): ?><div class="card"><h3>Nu au fost găsite companii, comunități sau profiluri Personal aprobate.</h3><p>Încearcă altă căutare.</p></div><?php endif; ?>
<?php include 'includes/footer.php'; ?>
