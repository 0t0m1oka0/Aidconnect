<?php require 'includes/config.php'; require 'includes/functions.php'; ?>
<?php
$params = [];
$where = " WHERE o.status='approved' ";
if (!empty($_GET['search'])) {
    $where .= " AND (o.title LIKE ? OR o.description LIKE ? OR o.region LIKE ? OR o.country LIKE ? OR o.type LIKE ?) ";
    $key = '%' . trim($_GET['search']) . '%';
    $params = array_merge($params, [$key,$key,$key,$key,$key]);
}
if (!empty($_GET['category'])) {
    $where .= " AND o.category_id = ? ";
    $params[] = (int)$_GET['category'];
}
if (!empty($_GET['type'])) {
    $where .= " AND o.type = ? ";
    $params[] = trim($_GET['type']);
}
$sql = "SELECT o.*, c.name AS category, org.name AS organization
        FROM opportunities o
        JOIN categories c ON o.category_id=c.id
        LEFT JOIN organizations org ON o.organization_id=org.id
        $where ORDER BY o.featured DESC, o.created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$opportunities = $stmt->fetchAll(PDO::FETCH_ASSOC);
$categories = get_categories($pdo);
?>
<?php include 'includes/header.php'; ?>
<div class="section-head">
    <div><h1 class="page-title">Oportunități</h1><p>Listă de granturi, proiecte, internship-uri, traininguri și voluntariat.</p></div>
    <?php if(is_logged()): ?><a class="btn" href="my_opportunities.php">Adaugă oportunitatea ta</a><?php endif; ?>
</div>

<form method="GET" class="filter-box">
    <div class="filter-grid">
        <input type="text" name="search" value="<?= h($_GET['search'] ?? '') ?>" placeholder="Caută după titlu, regiune, domeniu">
        <select name="category">
            <option value="">Toate categoriile</option>
            <?php foreach($categories as $cat): ?>
                <option value="<?= $cat['id'] ?>" <?= (isset($_GET['category']) && $_GET['category']==$cat['id'])?'selected':'' ?>><?= h($cat['name']) ?></option>
            <?php endforeach; ?>
        </select>
        <select name="type">
            <option value="">Toate tipurile</option>
            <?php foreach(['Grant','Voluntariat','Internship','Proiect','Training'] as $type): ?>
                <option <?= (isset($_GET['type']) && $_GET['type']==$type)?'selected':'' ?>><?= $type ?></option>
            <?php endforeach; ?>
        </select>
        <button class="btn" type="submit">Filtrează</button>
    </div>
</form>

<p class="small">Rezultate găsite: <?= count($opportunities) ?></p><br>
<div class="grid">
<?php foreach($opportunities as $o): ?>
    <div class="card">
        <span class="badge"><?= h($o['category']) ?></span>
        <h3><?= h($o['title']) ?></h3>
        <p><?= h(substr($o['description'], 0, 155)) ?>...</p>
        <div class="meta">
            <span><b>Tip:</b> <?= h($o['type']) ?></span>
            <span><b>Țară:</b> <?= h($o['country']) ?></span>
            <span><b>Deadline:</b> <?= h($o['deadline'] ?: 'Nespecificat') ?></span>
        </div>
        <div class="card-actions">
            <a class="btn" href="opportunity.php?id=<?= $o['id'] ?>">Detalii</a>
            <?php if(is_logged()): ?>
                <a class="btn btn-light" href="save_opportunity.php?id=<?= $o['id'] ?>">Salvează</a>
                <a class="btn btn-blue" href="apply.php?id=<?= $o['id'] ?>">Aplică</a>
            <?php else: ?>
                <a class="btn btn-light" href="login.php">Login pentru aplicare</a>
            <?php endif; ?>
        </div>
    </div>
<?php endforeach; ?>
</div>
<?php if(count($opportunities)==0): ?><div class="card"><p>Nu au fost găsite oportunități după filtrele selectate.</p></div><?php endif; ?>
<?php include 'includes/footer.php'; ?>
