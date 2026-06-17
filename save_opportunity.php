<?php require 'includes/config.php'; require 'includes/functions.php'; require_login(); ?>
<?php
$id = (int)($_GET['id'] ?? 0);
$uid = (int)$_SESSION['user_id'];

$opportunity_stmt = $pdo->prepare("SELECT id FROM opportunities WHERE id=? AND status='approved'");
$opportunity_stmt->execute([$id]);
if (!$opportunity_stmt->fetch()) {
    set_message('Oportunitatea nu există sau nu este disponibilă.', 'error');
    redirect('opportunities.php');
}

$stmt = $pdo->prepare('SELECT id FROM favorites WHERE user_id=? AND opportunity_id=?');
$stmt->execute([$uid, $id]);
if ($stmt->fetch()) {
    $del = $pdo->prepare('DELETE FROM favorites WHERE user_id=? AND opportunity_id=?');
    $del->execute([$uid, $id]);
    set_message('Oportunitatea a fost eliminată din salvări.');
} else {
    $ins = $pdo->prepare('INSERT IGNORE INTO favorites(user_id,opportunity_id) VALUES(?,?)');
    $ins->execute([$uid, $id]);
    set_message('Oportunitatea a fost salvată. Butonul este acum în starea „Salvat”.');
}

$return = $_GET['return'] ?? ('opportunity.php?id=' . $id);
$return = str_replace(["\r", "\n"], '', $return);
$parts = parse_url($return);
$path = basename($parts['path'] ?? '');
$allowed_paths = ['opportunities.php', 'opportunity.php', 'favorites.php'];

if (isset($parts['scheme']) || isset($parts['host']) || !in_array($path, $allowed_paths, true)) {
    $return = 'opportunity.php?id=' . $id;
}

redirect($return);
?>
