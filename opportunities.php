<?php require 'includes/config.php'; require 'includes/functions.php'; ?>
<?php
$params = [];
$where = " WHERE o.status='approved' ";

if (!empty($_GET['search'])) {
    $where .= " AND (o.title LIKE ? OR o.description LIKE ? OR o.region LIKE ? OR o.country LIKE ? OR o.type LIKE ?) ";
    $key = '%' . trim($_GET['search']) . '%';
    $params = array_merge($params, [$key, $key, $key, $key, $key]);
}
if (!empty($_GET['category'])) {
    $where .= " AND o.category_id = ? ";
    $params[] = (int)$_GET['category'];
}
if (!empty($_GET['type'])) {
    $where .= " AND o.type = ? ";
    $params[] = trim($_GET['type']);
}
if (!empty($_GET['country'])) {
    $where .= " AND o.country = ? ";
    $params[] = trim($_GET['country']);
}
if (!empty($_GET['organization'])) {
    $where .= " AND org.name LIKE ? ";
    $params[] = '%' . trim($_GET['organization']) . '%';
}

$deadline = $_GET['deadline'] ?? '';
if ($deadline === '7') {
    $where .= " AND o.deadline IS NOT NULL AND o.deadline BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 7 DAY) ";
} elseif ($deadline === '30') {
    $where .= " AND o.deadline IS NOT NULL AND o.deadline BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 30 DAY) ";
} elseif ($deadline === 'active') {
    $where .= " AND (o.deadline IS NULL OR o.deadline >= CURDATE()) ";
} elseif ($deadline === 'expired') {
    $where .= " AND o.deadline IS NOT NULL AND o.deadline < CURDATE() ";
} elseif ($deadline === 'no_deadline') {
    $where .= " AND o.deadline IS NULL ";
}

$per_page = 6;

$pagination_page = isset($_GET['page'])
    ? (int)$_GET['page']
    : 1;

if ($pagination_page < 1) {
    $pagination_page = 1;
}

$count_sql = "
    SELECT COUNT(*)
    FROM opportunities o
    JOIN categories c ON o.category_id = c.id
    LEFT JOIN organizations org ON o.organization_id = org.id
    $where
";

$count_stmt = $pdo->prepare($count_sql);
$count_stmt->execute($params);

$total_opportunities = (int)$count_stmt->fetchColumn();

$total_pages = (int)ceil($total_opportunities / $per_page);

if ($total_pages < 1) {
    $total_pages = 1;
}

if ($pagination_page > $total_pages) {
    $pagination_page = $total_pages;
}

$offset = ($pagination_page - 1) * $per_page;

$sql = "
    SELECT
        o.*,
        c.name AS category,
        org.name AS organization
    FROM opportunities o
    JOIN categories c ON o.category_id = c.id
    LEFT JOIN organizations org ON o.organization_id = org.id
    $where
    ORDER BY o.featured DESC, o.created_at DESC
    LIMIT $per_page OFFSET $offset
";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);

$opportunities = $stmt->fetchAll(PDO::FETCH_ASSOC);
$categories = get_categories($pdo);
$countries = $pdo->query("SELECT DISTINCT country FROM opportunities WHERE status='approved' AND country<>'' ORDER BY country")->fetchAll(PDO::FETCH_COLUMN);
$types = $pdo->query("SELECT DISTINCT type FROM opportunities WHERE status='approved' AND type<>'' ORDER BY type")->fetchAll(PDO::FETCH_COLUMN);

$saved_ids = [];
$application_statuses = [];
$current_user_id = is_logged() ? (int)$_SESSION['user_id'] : 0;

if ($current_user_id > 0) {
    $saved_stmt = $pdo->prepare('SELECT opportunity_id FROM favorites WHERE user_id=?');
    $saved_stmt->execute([$current_user_id]);
    $saved_ids = array_fill_keys(array_map('intval', $saved_stmt->fetchAll(PDO::FETCH_COLUMN)), true);

    $application_stmt = $pdo->prepare('SELECT opportunity_id, status FROM applications WHERE user_id=?');
    $application_stmt->execute([$current_user_id]);
    foreach ($application_stmt->fetchAll(PDO::FETCH_ASSOC) as $application) {
        $application_statuses[(int)$application['opportunity_id']] = $application['status'];
    }
}

$return_url = 'opportunities.php';
if (!empty($_SERVER['QUERY_STRING'])) {
    $return_url .= '?' . $_SERVER['QUERY_STRING'];
}
?>
<?php include 'includes/header.php'; ?>
<section class="page-hero showcase-hero showcase-hero-opportunities">
    <div class="showcase-hero-inner">
        <div class="showcase-hero-copy">
            <span class="showcase-kicker">Filtrează rapid</span>
            <h1>Oportunități IT</h1>
            <p>Explorează granturi tehnologice, proiecte software, internshipuri, traininguri și voluntariat digital.<br>Folosește filtrele ca să găsești direcția potrivită pentru cariera ta în IT.</p>

            <div class="showcase-badges">
                <span class="showcase-badge"><b><?= $total_opportunities ?></b> rezultate</span>
                <span class="showcase-badge"><b>IT</b> carieră</span>
                <span class="showcase-badge"><b>DEV</b> proiecte</span>
            </div>
        </div>

        <div class="showcase-character showcase-character-opportunities">
            <img src="assets/img/oportunitati2.png" alt="Mascota AidConnect cu laptop">
        </div>
    </div>
</section>

<div class="section-head">
    <div><span class="page-kicker">lista activă</span><h2>Alege oportunitatea IT potrivită</h2><p>Rezultatele se actualizează în baza filtrelor selectate.</p></div>
    <?php if(is_logged()): ?><a class="btn" href="my_opportunities.php">Adaugă oportunitate IT</a><?php endif; ?>
</div>

<div class="sidebar-layout">
    <aside class="filters-sidebar">
        <h3>Filtrare</h3>
        <form method="GET">
            <label>Căutare rapidă</label>
            <input type="text" name="search" value="<?= h($_GET['search'] ?? '') ?>" placeholder="Frontend, Java, cloud, remote">

            <label>Tip</label>
            <select name="type">
                <option value="">Toate tipurile</option>
                <?php foreach($types as $type): ?>
                    <option value="<?= h($type) ?>" <?= (($_GET['type'] ?? '')==$type)?'selected':'' ?>><?= h($type) ?></option>
                <?php endforeach; ?>
            </select>

            <label>Țară</label>
            <select name="country">
                <option value="">Toate țările</option>
                <?php foreach($countries as $country): ?>
                    <option value="<?= h($country) ?>" <?= (($_GET['country'] ?? '')==$country)?'selected':'' ?>><?= h($country) ?></option>
                <?php endforeach; ?>
            </select>

            <label>Deadline</label>
            <select name="deadline">
                <option value="" <?= $deadline===''?'selected':'' ?>>Orice deadline</option>
                <option value="active" <?= $deadline==='active'?'selected':'' ?>>Active</option>
                <option value="7" <?= $deadline==='7'?'selected':'' ?>>Următoarele 7 zile</option>
                <option value="30" <?= $deadline==='30'?'selected':'' ?>>Următoarele 30 zile</option>
                <option value="expired" <?= $deadline==='expired'?'selected':'' ?>>Expirate</option>
                <option value="no_deadline" <?= $deadline==='no_deadline'?'selected':'' ?>>Fără deadline</option>
            </select>

            <label>Categorie</label>
            <select name="category">
                <option value="">Toate categoriile</option>
                <?php foreach($categories as $cat): ?>
                    <option value="<?= $cat['id'] ?>" <?= (isset($_GET['category']) && $_GET['category']==$cat['id'])?'selected':'' ?>><?= h($cat['name']) ?></option>
                <?php endforeach; ?>
            </select>

            <label>Organizație sau persoană</label>
            <input type="text" name="organization" value="<?= h($_GET['organization'] ?? '') ?>" placeholder="Microsoft, Tekwill, mentor...">

            <div class="filter-actions">
                <button class="btn" type="submit">Filtrează</button>
                <a class="btn btn-light" href="opportunities.php">Reset</a>
            </div>
        </form>
    </aside>

    <div class="content-area">
        <p class="results-label">Rezultate găsite: <b><?= $total_opportunities ?></b></p><br>
        <div class="grid">
        <?php foreach($opportunities as $o): ?>
            <?php
                $opportunity_id = (int)$o['id'];
                $is_owner = $current_user_id > 0 && !empty($o['user_id']) && (int)$o['user_id'] === $current_user_id;
                $is_saved = isset($saved_ids[$opportunity_id]);
                $application_status = $application_statuses[$opportunity_id] ?? null;
            ?>
            <div class="card feature-card">
                <div>
                    <span class="badge"><?= h($o['category']) ?></span>
                    <h3><?= h($o['title']) ?></h3>
                    <p><?= h(substr($o['description'], 0, 155)) ?>...</p>
                </div>
                <div>
                    <div class="meta">
                        <span><b>Tip:</b> <?= h($o['type']) ?></span>
                        <span><b>Țară:</b> <?= h($o['country']) ?></span>
                        <span><b>Publicat de:</b> <?= h($o['organization'] ?: 'Personal') ?></span>
                        <span><b>Deadline:</b> <?= h($o['deadline'] ?: 'Nespecificat') ?></span>
                    </div>
                    <div class="card-actions">
                        <a class="btn" href="opportunity.php?id=<?= $opportunity_id ?>">Detalii</a>
                        <?php if(is_logged()): ?>
                            <?php if($is_owner): ?>
                                <span class="btn btn-state">Oportunitatea ta</span>
                            <?php else: ?>
                                <a class="btn btn-light <?= $is_saved ? 'btn-saved' : '' ?>" href="save_opportunity.php?id=<?= $opportunity_id ?>&return=<?= urlencode($return_url) ?>">
                                    <?= $is_saved ? '✓ Salvat' : 'Salvează' ?>
                                </a>
                                <?php if($application_status): ?>
                                    <span class="btn btn-applied">✓ Aplicat</span>
                                <?php else: ?>
                                    <a class="btn btn-blue" href="apply.php?id=<?= $opportunity_id ?>">Aplică</a>
                                <?php endif; ?>
                            <?php endif; ?>
                        <?php else: ?>
                            <a class="btn btn-light" href="login.php">Login pentru aplicare</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
        </div>
        <?php if(count($opportunities)==0): ?><div class="card"><h3>Nu am găsit oportunități IT.</h3><p>Schimbă filtrele sau revino mai târziu.</p></div><?php endif; ?>
                
            <?php if ($total_pages > 1): ?>
    <?php
    /*
     * Păstrăm filtrele selectate când utilizatorul
     * trece la pagina următoare.
     */
    $pagination_params = $_GET;
    unset($pagination_params['page']);
    ?>

    <nav class="pagination" aria-label="Navigare între pagini">

        <?php if ($pagination_page > 1): ?>
            <?php
            $previous_params = $pagination_params;
            $previous_params['page'] = $pagination_page - 1;
            ?>

            <a
                class="pagination-button"
                href="?<?= h(http_build_query($previous_params)) ?>"
            >
                ← Anterior
            </a>
        <?php endif; ?>

        <div class="pagination-pages">
            <?php for ($page_number = 1; $page_number <= $total_pages; $page_number++): ?>
                <?php
                $page_params = $pagination_params;
                $page_params['page'] = $page_number;
                ?>

                <a
                    class="pagination-number <?= $page_number === $pagination_page ? 'active' : '' ?>"
                    href="?<?= h(http_build_query($page_params)) ?>"
                >
                    <?= $page_number ?>
                </a>
            <?php endfor; ?>
        </div>

        <?php if ($pagination_page < $total_pages): ?>
            <?php
            $next_params = $pagination_params;
            $next_params['page'] = $pagination_page + 1;
            ?>

            <a
                class="pagination-button"
                href="?<?= h(http_build_query($next_params)) ?>"
            >
                Următor →
            </a>
        <?php endif; ?>

    </nav>
<?php endif; ?>

    </div>
</div>
<?php include 'includes/footer.php'; ?>
