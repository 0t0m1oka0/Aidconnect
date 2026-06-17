<?php require 'includes/config.php'; require 'includes/functions.php'; ?>
<?php
$guides = $pdo->query('SELECT * FROM guides ORDER BY created_at DESC')->fetchAll(PDO::FETCH_ASSOC);

$pdf_files = [
    1 => 'ghid-selectarea-oportunitatii-it.pdf',
    2 => 'ghid-propunere-proiect-it.pdf',
    3 => 'ghid-internship-it.pdf',
    4 => 'ghid-grant-it.pdf'
];
?>
<?php include 'includes/header.php'; ?>

<div class="guide-page-layout">
    <div class="guide-main-column">
        <section class="guide-intro-panel">
            <span class="page-kicker">aplică mai clar în IT</span>
            <h1>Ghid de<br>aplicare</h1>
            <p>Resurse PDF pentru internshipuri IT, granturi tehnologice, proiecte software, portofoliu și pregătirea unei aplicări clare.</p>

            <div class="guide-intro-badges">
                <span class="hero-tool"><b><?= count($guides) ?></b> ghiduri PDF</span>
                <span class="hero-tool"><b>CV</b> tehnic</span>
                <span class="hero-tool"><b>IT</b> checklist</span>
            </div>
        </section>

        <div class="guide-section-head">
            <span class="page-kicker">resurse IT</span>
            <h2>Învață pașii corecți</h2>
            <p>Alege tema potrivită și descarcă ghidul PDF direct pe dispozitiv.</p>
        </div>

        <?php if(count($guides)): ?>
            <div class="guide-cards-grid">
                <?php foreach($guides as $g): ?>
                    <?php
                        $custom_pdf = 'guide-' . (int)$g['id'] . '.pdf';
                        $pdf = is_file(__DIR__ . '/assets/pdfs/' . $custom_pdf)
                            ? $custom_pdf
                            : ($pdf_files[(int)$g['id']] ?? 'ghid-aplicare-it.pdf');
                    ?>
                    <article class="guide-resource-card">
                        <div>
                            <span class="badge"><?= h($g['category']) ?></span>
                            <h3><?= h($g['title']) ?></h3>
                            <p><?= h(substr($g['content'], 0, 180)) ?>...</p>
                        </div>

                        <div class="card-actions">
                            <a class="btn" href="assets/pdfs/<?= h($pdf) ?>" download>Citește PDF</a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="card">
                <h3>Nu există ghiduri încă.</h3>
                <p>Administratorul poate adăuga teme noi din panoul de administrare.</p>
            </div>
        <?php endif; ?>
    </div>

    <aside class="guide-sticky-column" aria-label="Banner Ghid de aplicare">
        <div class="guide-sticky-banner">
            <img src="assets/img/ghid_de_aplicare.png" alt="Ghid de aplicare IT AidConnect">
        </div>
    </aside>
</div>

<?php include 'includes/footer.php'; ?>
