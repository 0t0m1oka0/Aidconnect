<?php require 'includes/config.php'; require 'includes/functions.php'; require_login(); ?>
<?php
$id=(int)($_GET['id'] ?? 0);
$uid=(int)$_SESSION['user_id'];
$stmt=$pdo->prepare('SELECT id FROM favorites WHERE user_id=? AND opportunity_id=?');
$stmt->execute([$uid,$id]);
if($stmt->fetch()){
    $del=$pdo->prepare('DELETE FROM favorites WHERE user_id=? AND opportunity_id=?');
    $del->execute([$uid,$id]);
    set_message('Oportunitatea a fost eliminată din salvări.');
} else {
    $ins=$pdo->prepare('INSERT IGNORE INTO favorites(user_id,opportunity_id) VALUES(?,?)');
    $ins->execute([$uid,$id]);
    set_message('Oportunitatea a fost salvată.');
}
redirect('opportunity.php?id='.$id);
?>
