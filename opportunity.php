<?php require 'includes/config.php'; require 'includes/functions.php'; ?>
<?php
$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT o.*, c.name AS category, org.name AS organization, org.description AS org_description
    FROM opportunities o
    JOIN categories c ON o.category_id=c.id
    LEFT JOIN organizations org ON o.organization_id=org.id
    WHERE o.id=? AND o.status='approved'");
$stmt->execute([$id]);
$o = $stmt->fetch(PDO::FETCH_ASSOC);
if(!$o){ set_message('Oportunitatea nu a fost găsită.', 'error'); redirect('opportunities.php'); }
$is_owner = is_logged() && !empty($o['user_id']) && (int)$o['user_id'] === (int)$_SESSION['user_id'];

$already_applied = false;

if (is_logged() && !$is_owner) {
    $check = $pdo->prepare('SELECT COUNT(*) FROM applications WHERE user_id = ? AND opportunity_id = ?');
    $check->execute([(int)$_SESSION['user_id'], $o['id']]);
    $already_applied = (int)$check->fetchColumn() > 0;
}
?>
<?php include 'includes/header.php'; ?>
<div class="grid-2">
    <div class="card">
        <span class="badge"><?= h($o['category']) ?></span>
        <h1><?= h($o['title']) ?></h1>
        <div class="meta">
            <span><b>Tip:</b> <?= h($o['type']) ?></span>
            <span><b>Regiune:</b> <?= h($o['region']) ?></span>
            <span><b>Țară:</b> <?= h($o['country']) ?></span>
            <span><b>Deadline:</b> <?= h($o['deadline'] ?: 'Nespecificat') ?></span>
            <span><b>Buget:</b> <?= h($o['budget'] ?: 'Nespecificat') ?></span>
        </div>
        <h3>Descriere</h3>
        <p><?= nl2br(h($o['description'])) ?></p><br>
        <h3>Cerințe</h3>
        <p><?= nl2br(h($o['requirements'] ?: 'Nu sunt cerințe suplimentare.')) ?></p>
        <div class="card-actions">
           <?php if(is_logged()): ?>

    <?php if($is_owner): ?>
        <a class="btn" href="received_applications.php?opportunity_id=<?= $o['id'] ?>">
            Gestionează aplicările
        </a>

        <a class="btn btn-light" href="my_opportunities.php?edit=<?= $o['id'] ?>">
            Editează oportunitatea
        </a>

    <?php elseif($already_applied): ?>
        <span class="btn btn-light">Ai aplicat deja</span>

        <a class="btn btn-light" href="save_opportunity.php?id=<?= $o['id'] ?>">
            Salvează
        </a>

    <?php else: ?>
        <a class="btn" href="apply.php?id=<?= $o['id'] ?>">Aplică</a>

        <a class="btn btn-light" href="save_opportunity.php?id=<?= $o['id'] ?>">
            Salvează
        </a>
    <?php endif; ?>

<?php else: ?>
    <a class="btn" href="login.php">Autentifică-te pentru a aplica</a>
<?php endif; ?>
            <a class="btn btn-light" href="opportunities.php">Înapoi</a>
        </div>
    </div>
    <div class="card">
        <h3>Organizație</h3>
        <p><b><?= h($o['organization'] ?: 'Fără organizație specificată') ?></b></p>
        <p><?= h($o['org_description'] ?: 'Această oportunitate poate fi adăugată de un utilizator sau de admin fără organizație.') ?></p>
    </div>
</div>
<?php include 'includes/footer.php'; ?>
