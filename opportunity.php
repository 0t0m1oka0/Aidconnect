<?php require 'includes/config.php'; require 'includes/functions.php'; ?>
<?php
$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT o.*, c.name AS category, org.name AS organization, org.description AS org_description, org.type AS organization_type
    FROM opportunities o
    JOIN categories c ON o.category_id=c.id
    LEFT JOIN organizations org ON o.organization_id=org.id
    WHERE o.id=? AND o.status='approved'");
$stmt->execute([$id]);
$o = $stmt->fetch(PDO::FETCH_ASSOC);
if(!$o){ set_message('Oportunitatea nu a fost găsită.', 'error'); redirect('opportunities.php'); }

$is_owner = is_logged() && !empty($o['user_id']) && (int)$o['user_id'] === (int)$_SESSION['user_id'];
$is_saved = false;
$application = null;

if (is_logged() && !$is_owner) {
    $saved_stmt = $pdo->prepare('SELECT COUNT(*) FROM favorites WHERE user_id=? AND opportunity_id=?');
    $saved_stmt->execute([(int)$_SESSION['user_id'], $o['id']]);
    $is_saved = (int)$saved_stmt->fetchColumn() > 0;

    $application_stmt = $pdo->prepare('SELECT status FROM applications WHERE user_id=? AND opportunity_id=?');
    $application_stmt->execute([(int)$_SESSION['user_id'], $o['id']]);
    $application = $application_stmt->fetch(PDO::FETCH_ASSOC);
}
?>
<?php include 'includes/header.php'; ?>
<section class="page-hero">
    <div class="page-hero-inner">
        <div>
            <span class="page-kicker"><?= h($o['category']) ?> IT</span>
            <h1><?= h($o['title']) ?></h1>
            <p>Analizează tehnologiile, cerințele și deadline-ul înainte de a trimite aplicarea.</p>
        </div>
        <img src="assets/img/oportunitati2.png" alt="Detalii oportunitate IT AidConnect">
    </div>
</section>
<div class="grid-2 opportunity-detail">
    <div class="card">
        <span class="badge"><?= h($o['category']) ?></span>
        <h1><?= h($o['title']) ?></h1>
        <div class="meta">
            <span><b>Tip:</b> <?= h($o['type']) ?></span>
            <span><b>Regiune:</b> <?= h($o['region']) ?></span>
            <span><b>Țară:</b> <?= h($o['country']) ?></span>
            <span><b>Deadline:</b> <?= h($o['deadline'] ?: 'Nespecificat') ?></span>
            <span><b>Buget/beneficii:</b> <?= h($o['budget'] ?: 'Nespecificat') ?></span>
        </div>
        <h3>Descriere</h3>
        <p><?= nl2br(h($o['description'])) ?></p><br>
        <h3>Cerințe tehnice</h3>
        <p><?= nl2br(h($o['requirements'] ?: 'Nu sunt cerințe suplimentare.')) ?></p>
        <div class="card-actions">
            <?php if(is_logged()): ?>
                <?php if($is_owner): ?>
                    <a class="btn" href="received_applications.php?opportunity_id=<?= $o['id'] ?>">Gestionează aplicările</a>
                    <a class="btn btn-light" href="my_opportunities.php?edit=<?= $o['id'] ?>">Editează oportunitatea</a>
                <?php else: ?>
                    <?php if($application): ?>
                        <span class="btn btn-applied">✓ Aplicat</span>
                    <?php else: ?>
                        <a class="btn" href="apply.php?id=<?= $o['id'] ?>">Aplică</a>
                    <?php endif; ?>

                    <a class="btn btn-light <?= $is_saved ? 'btn-saved' : '' ?>" href="save_opportunity.php?id=<?= $o['id'] ?>&return=<?= urlencode('opportunity.php?id=' . $o['id']) ?>">
                        <?= $is_saved ? '✓ Salvat' : 'Salvează' ?>
                    </a>
                <?php endif; ?>
            <?php else: ?>
                <a class="btn" href="login.php">Autentifică-te pentru a aplica</a>
            <?php endif; ?>
            <a class="btn btn-light" href="opportunities.php">Înapoi</a>
        </div>
    </div>
    <div class="card">
        <span class="badge"><?= h($o['organization_type'] ?: 'Personal') ?></span>
        <h3>Publicat de</h3>
        <p><b><?= h($o['organization'] ?: 'Persoană independentă') ?></b></p><br>
        <p><?= h($o['org_description'] ?: 'Această oportunitate IT a fost publicată de un utilizator individual și aprobată de administrator.') ?></p>
        <div class="card-actions"><a class="btn btn-light" href="organizations.php">Vezi organizații și persoane</a></div>
    </div>
</div>
<?php include 'includes/footer.php'; ?>
