<?php require 'includes/config.php'; require 'includes/functions.php'; require_login(); ?>
<?php
$uid = (int)$_SESSION['user_id'];
$allowed_statuses = ['reviewed', 'accepted', 'rejected'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['application_id'], $_POST['status'])) {
    $application_id = (int)$_POST['application_id'];
    $status = $_POST['status'];

    if (!in_array($status, $allowed_statuses, true)) {
        set_message('Status invalid.', 'error');
        redirect('received_applications.php');
    }

    $check = $pdo->prepare('
        SELECT a.id 
        FROM applications a 
        JOIN opportunities o ON a.opportunity_id = o.id 
        WHERE a.id = ? AND o.user_id = ?
    ');
    $check->execute([$application_id, $uid]);

    if ($check->fetch()) {
        $update = $pdo->prepare('UPDATE applications SET status = ? WHERE id = ?');
        $update->execute([$status, $application_id]);

        if ($status === 'accepted') {
            set_message('Aplicarea a fost acceptată.');
        } elseif ($status === 'rejected') {
            set_message('Aplicarea a fost respinsă.');
        } else {
            set_message('Aplicarea a fost marcată ca analizată.');
        }
    } else {
        set_message('Nu ai dreptul să modifici această aplicare.', 'error');
    }

    $back = 'received_applications.php';
    if (!empty($_POST['opportunity_id'])) {
        $back .= '?opportunity_id=' . (int)$_POST['opportunity_id'];
    }

    redirect($back);
}

$opportunity_id = (int)($_GET['opportunity_id'] ?? 0);

$my_opps = $pdo->prepare('SELECT id, title FROM opportunities WHERE user_id = ? ORDER BY created_at DESC');
$my_opps->execute([$uid]);
$my_opportunities = $my_opps->fetchAll(PDO::FETCH_ASSOC);

$params = [$uid];
$where = 'WHERE o.user_id = ?';

if ($opportunity_id > 0) {
    $where .= ' AND o.id = ?';
    $params[] = $opportunity_id;
}

$sql = "
    SELECT 
        a.*, 
        u.name AS applicant_name, 
        u.email AS applicant_email, 
        o.title AS opportunity_title, 
        o.id AS opportunity_id
    FROM applications a
    JOIN users u ON a.user_id = u.id
    JOIN opportunities o ON a.opportunity_id = o.id
    $where
    ORDER BY a.created_at DESC
";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$applications = $stmt->fetchAll(PDO::FETCH_ASSOC);

$count_stmt = $pdo->prepare("
    SELECT 
        COUNT(*) AS total,
        SUM(a.status = 'sent') AS sent,
        SUM(a.status = 'reviewed') AS reviewed,
        SUM(a.status = 'accepted') AS accepted,
        SUM(a.status = 'rejected') AS rejected
    FROM applications a
    JOIN opportunities o ON a.opportunity_id = o.id
    WHERE o.user_id = ?
");
$count_stmt->execute([$uid]);
$counts = $count_stmt->fetch(PDO::FETCH_ASSOC);
?>

<?php include 'includes/header.php'; ?>

<div class="section-head">
    <div>
        <h1 class="page-title">Aplicări primite</h1>
        <p>Gestionează aplicările trimise de utilizatori la oportunitățile create de tine.</p>
    </div>
    <a class="btn btn-light" href="my_opportunities.php">Înapoi la oportunitățile mele</a>
</div>

<div class="stats">
    <div class="stat">
        <strong><?= (int)$counts['total'] ?></strong>
        <span>Total aplicări primite</span>
    </div>
    <div class="stat">
        <strong><?= (int)$counts['sent'] ?></strong>
        <span>Noi</span>
    </div>
    <div class="stat">
        <strong><?= (int)$counts['accepted'] ?></strong>
        <span>Acceptate</span>
    </div>
    <div class="stat">
        <strong><?= (int)$counts['rejected'] ?></strong>
        <span>Respinse</span>
    </div>
</div>

<form method="GET" class="filter-box">
    <div class="filter-grid">
        <div>
            <label>Filtrează după oportunitatea ta</label>
            <select name="opportunity_id">
                <option value="0">Toate oportunitățile mele</option>

                <?php foreach ($my_opportunities as $op): ?>
                    <option value="<?= $op['id'] ?>" <?= $opportunity_id === (int)$op['id'] ? 'selected' : '' ?>>
                        <?= h($op['title']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div style="display:flex;align-items:end;gap:8px">
            <button class="btn" type="submit">Filtrează</button>
            <a class="btn btn-light" href="received_applications.php">Reset</a>
        </div>
    </div>
</form>

<div class="table-wrap">
    <table>
        <tr>
            <th>Oportunitate</th>
            <th>Aplicat de</th>
            <th>Mesaj</th>
            <th>Status</th>
            <th>Data</th>
            <th>Acțiuni</th>
        </tr>

        <?php if (count($applications)): ?>
            <?php foreach ($applications as $a): ?>
                <tr>
                    <td>
                        <b><?= h($a['opportunity_title']) ?></b>
                    </td>

                    <td>
                        <?= h($a['applicant_name']) ?><br>
                        <span class="small"><?= h($a['applicant_email']) ?></span>
                    </td>

                    <td>
                        <?= nl2br(h($a['message'])) ?>
                    </td>

                    <td>
                        <span class="badge <?= h($a['status']) ?>">
                            <?= h($a['status']) ?>
                        </span>
                    </td>

                    <td>
                        <?= h($a['created_at']) ?>
                    </td>

                    <td>
                        <form class="inline-form" method="POST">
                            <input type="hidden" name="application_id" value="<?= $a['id'] ?>">
                            <input type="hidden" name="opportunity_id" value="<?= $opportunity_id ?>">
                            <input type="hidden" name="status" value="reviewed">
                            <button class="btn btn-light" type="submit">Analizată</button>
                        </form>

                        <form class="inline-form" method="POST">
                            <input type="hidden" name="application_id" value="<?= $a['id'] ?>">
                            <input type="hidden" name="opportunity_id" value="<?= $opportunity_id ?>">
                            <input type="hidden" name="status" value="accepted">
                            <button class="btn" type="submit">Acceptă</button>
                        </form>

                        <form class="inline-form" method="POST" onsubmit="return confirm('Sigur respingi această aplicare?')">
                            <input type="hidden" name="application_id" value="<?= $a['id'] ?>">
                            <input type="hidden" name="opportunity_id" value="<?= $opportunity_id ?>">
                            <input type="hidden" name="status" value="rejected">
                            <button class="btn btn-danger" type="submit">Respinge</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="6">Nu ai primit încă aplicări la oportunitățile tale.</td>
            </tr>
        <?php endif; ?>
    </table>
</div>

<?php include 'includes/footer.php'; ?>