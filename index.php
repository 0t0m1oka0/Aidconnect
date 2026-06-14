<?php require 'includes/config.php'; require 'includes/functions.php'; ?>
<?php
$opps_count = count_table($pdo, 'opportunities');
$orgs_count = count_table($pdo, 'organizations');
$users_count = count_table($pdo, 'users');
$guides_count = count_table($pdo, 'guides');

$featured = $pdo->query("SELECT o.*, c.name AS category, org.name AS organization
    FROM opportunities o
    JOIN categories c ON o.category_id=c.id
    LEFT JOIN organizations org ON o.organization_id=org.id
    WHERE o.status='approved'
    ORDER BY o.featured DESC, o.created_at DESC
    LIMIT 3")->fetchAll(PDO::FETCH_ASSOC);
?>
<?php include 'includes/header.php'; ?>
<section class="hero">
    <div>
        <span class="badge">International Development</span>
        <h1>AidConnect – oportunități internaționale într-un singur loc</h1>
        <p>Descoperă granturi, proiecte, internship-uri, voluntariat, organizații finanțatoare și ghiduri de aplicare.</p>
        <div class="tag-row">
            <span class="tag">Granturi</span><span class="tag">Voluntariat</span><span class="tag">Internship</span><span class="tag">Proiecte</span>
        </div>
        <a class="btn" href="opportunities.php">Vezi oportunități</a>
        <a class="btn btn-light" href="register.php">Creează cont</a>
    </div>
    <div class="hero-card">
        <h3>Caută rapid</h3>
        <form method="GET" action="opportunities.php">
            <label>Cuvânt cheie</label>
            <input type="text" name="search" placeholder="ex: educație, grant, Moldova">
            <label>Categorie</label>
            <select name="category">
                <option value="">Toate categoriile</option>
                <?php foreach(get_categories($pdo) as $cat): ?>
                    <option value="<?= $cat['id'] ?>"><?= h($cat['name']) ?></option>
                <?php endforeach; ?>
            </select><br><br>
            <button class="btn" type="submit">Caută</button>
        </form>
    </div>
</section>

<div class="stats">
    <div class="stat"><strong><?= $opps_count ?></strong><span>Oportunități în platformă</span></div>
    <div class="stat"><strong><?= $orgs_count ?></strong><span>Organizații și ONG-uri</span></div>
    <div class="stat"><strong><?= $guides_count ?></strong><span>Ghiduri utile</span></div>
    <div class="stat"><strong><?= $users_count ?></strong><span>Utilizatori înregistrați</span></div>
</div>

<div class="section-head">
    <div><h2>Oportunități recomandate</h2><p>Ultimele granturi, proiecte și programe aprobate.</p></div>
    <a class="btn btn-light" href="opportunities.php">Toate oportunitățile</a>
</div>
<div class="grid">
<?php foreach($featured as $o): ?>
    <div class="card">
        <span class="badge"><?= h($o['category']) ?></span>
        <h3><?= h($o['title']) ?></h3>
        <p><?= h(substr($o['description'], 0, 140)) ?>...</p>
        <div class="meta"><span><b>Regiune:</b> <?= h($o['region']) ?></span><span><b>Deadline:</b> <?= h($o['deadline']) ?></span></div>
        <div class="card-actions">
            <a class="btn" href="opportunity.php?id=<?= $o['id'] ?>">Detalii</a>
            <a class="btn btn-light" href="organizations.php">Organizații</a>
        </div>
    </div>
<?php endforeach; ?>
</div>

<div class="section-head"><h2>Ce poți face pe platformă?</h2></div>
<div class="grid">
    <div class="card"><h3>Explorezi oportunități</h3><p>Poți filtra granturi, voluntariat, internship-uri și proiecte după categorie, regiune sau cuvânt cheie.</p></div>
    <div class="card"><h3>Încarci producția ta</h3><p>Utilizatorii autentificați pot adăuga propriile oportunități, care vor fi verificate de admin.</p></div>
    <div class="card"><h3>Administrezi conținutul</h3><p>Adminul gestionează oportunități, organizații, ghiduri, utilizatori, aplicări și mesaje.</p></div>
</div>
<?php include 'includes/footer.php'; ?>
