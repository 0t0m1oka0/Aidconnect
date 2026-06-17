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
    <div class="hero-search-panel">
        <span class="eyebrow">carieră IT + oportunități</span>
        <h1>Găsește drumul tău în <span>IT</span></h1>
        <p class="hero-lead">AidConnect te ajută să descoperi internshipuri IT, granturi tehnologice, traininguri, proiecte software, voluntariat digital și resurse pentru carieră.</p>

        <form method="GET" action="opportunities.php" class="hero-quick-search">
            <input type="text" name="search" placeholder="Caută: internship, grant, web, Moldova, remote">
            <button class="btn" type="submit">Caută acum</button>
        </form>

        <p class="small hero-action-text">Alege o direcție și începe simplu:</p>
        <div class="card-actions">
            <a class="btn" href="opportunities.php">Vezi oportunități</a>
            <a class="btn btn-light" href="guide.php">Ghid aplicare</a>
            <?php if(is_logged()): ?>
                <a class="btn btn-light" href="dashboard.php">Contul meu</a>
            <?php else: ?>
                <a class="btn btn-light" href="register.php">Creează cont</a>
            <?php endif; ?>
        </div>

        <div class="hero-tools">
            <span class="hero-tool"><b>01</b> Oportunități verificate</span>
            <span class="hero-tool"><b>02</b> Aplicare mai clară</span>
            <span class="hero-tool"><b>03</b> Organizații utile</span>
        </div>
    </div>

    <div class="hero-banner" aria-label="Mascota AidConnect pentru carieră IT">
        <div class="hero-image-wrap"><img src="assets/img/home2.png" alt="Banner principal AidConnect"></div>
        <div class="floating-card float-top">
            <small>career helper</small>
            <strong>Ai direcție, ai pași.</strong>
            <p>Mascota te ghidează spre resursele potrivite.</p>
        </div>
        <div class="floating-card float-bottom">
            <small>smart search</small>
            <strong>Internship • Grant • Job</strong>
            <p>Toate variantele importante într-un singur loc.</p>
        </div>
    </div>
</section>

<div class="brand-marquee" aria-hidden="true">
    <div class="marquee-track">
        <span>Internshipuri IT</span><span>Granturi IT</span><span>Traininguri</span><span>Companii IT</span><span>Ghid de aplicare</span><span>Resurse IT</span>
        <span>Internshipuri IT</span><span>Granturi IT</span><span>Traininguri</span><span>Companii IT</span><span>Ghid de aplicare</span><span>Resurse IT</span>
    </div>
</div>

<div class="stats">
    <div class="stat"><strong><?= $opps_count ?></strong><span>Oportunități în platformă</span></div>
    <div class="stat"><strong><?= $orgs_count ?></strong><span>Companii și comunități IT</span></div>
    <div class="stat"><strong><?= $guides_count ?></strong><span>Ghiduri PDF pentru IT</span></div>
    <div class="stat"><strong><?= $users_count ?></strong><span>Utilizatori înregistrați</span></div>
</div>

<div class="section-head">
    <div>
        <span class="page-kicker">ce găsești aici</span>
        <h2>Tot ce ai nevoie pentru următorul pas</h2>
        <p>Platforma este gândită pentru utilizare ușoară: cauți, citești detaliile, salvezi și aplici.</p>
    </div>
</div>
<div class="service-list">
    <a class="service-row" href="opportunities.php">
        <span class="num">[001]</span>
        <div><h3>Oportunități</h3><p>Joburi, internshipuri, granturi, traininguri și proiecte potrivite pentru domeniul IT.</p></div>
        <span class="arrow">↗</span>
    </a>
    <a class="service-row" href="guide.php">
        <span class="num">[002]</span>
        <div><h3>Ghid aplicare</h3><p>Pași simpli pentru CV, mesaj de aplicare, cerințe și pregătirea dosarului.</p></div>
        <span class="arrow">↗</span>
    </a>
    <a class="service-row" href="organizations.php">
        <span class="num">[003]</span>
        <div><h3>Organizații</h3><p>Companii, comunități și persoane care publică internshipuri, proiecte, mentorat și resurse IT.</p></div>
        <span class="arrow">↗</span>
    </a>
</div>

<div class="section-head">
    <div>
        <span class="page-kicker">selectate pentru tine</span>
        <h2>Oportunități recomandate</h2>
        <p>Ultimele granturi tehnologice, proiecte software și programe IT aprobate în platformă.</p>
    </div>
    <a class="btn btn-light" href="opportunities.php">Toate oportunitățile</a>
</div>
<div class="grid">
<?php foreach($featured as $o): ?>
    <div class="card feature-card">
        <div>
            <span class="index">[ <?= h($o['type']) ?> ]</span><br><br>
            <span class="badge"><?= h($o['category']) ?></span>
            <h3><?= h($o['title']) ?></h3>
            <p><?= h(substr($o['description'], 0, 140)) ?>...</p>
        </div>
        <div>
            <div class="meta"><span><b>Regiune:</b> <?= h($o['region']) ?></span><span><b>Deadline:</b> <?= h($o['deadline'] ?: 'Nespecificat') ?></span></div>
            <div class="card-actions">
                <a class="btn" href="opportunity.php?id=<?= $o['id'] ?>">Detalii</a>
                <a class="btn btn-light" href="organizations.php">Organizații</a>
            </div>
        </div>
    </div>
<?php endforeach; ?>
<?php if(!count($featured)): ?>
    <div class="card"><h3>Nu există încă oportunități aprobate.</h3><p>Revino mai târziu sau adaugă prima oportunitate din contul tău.</p></div>
<?php endif; ?>
</div>

<div class="cta-band">
    <div>
        <h2>Aplicarea devine mai simplă când știi pașii.</h2>
        <p>Intră în ghid, pregătește mesajul și salvează oportunitățile care te interesează.</p>
    </div>
    <a class="btn btn-light" href="guide.php">Deschide ghidul</a>
</div>
<?php include 'includes/footer.php'; ?>
