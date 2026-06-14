<?php require '../includes/config.php'; require '../includes/functions.php'; ?>
<?php
require_admin();
if(isset($_GET['delete'])){ $id=(int)$_GET['delete']; if($id==(int)$_SESSION['user_id']) set_message('Nu poți șterge propriul cont.', 'error'); else { $pdo->prepare('DELETE FROM users WHERE id=?')->execute([$id]); set_message('Utilizatorul a fost șters.'); } redirect('users.php'); }
if(isset($_GET['toggle'])){ $id=(int)$_GET['toggle']; if($id!=(int)$_SESSION['user_id']){ $pdo->prepare("UPDATE users SET status=IF(status='active','blocked','active') WHERE id=?")->execute([$id]); set_message('Statusul utilizatorului a fost modificat.'); } redirect('users.php'); }
if($_SERVER['REQUEST_METHOD']==='POST'){
    $id=(int)$_POST['id']; $name=trim($_POST['name']); $email=trim($_POST['email']); $role=$_POST['role'];
    if($name===''||!filter_var($email,FILTER_VALIDATE_EMAIL)) set_message('Date invalide.', 'error');
    else { $pdo->prepare('UPDATE users SET name=?, email=?, role=? WHERE id=?')->execute([$name,$email,$role,$id]); set_message('Utilizatorul a fost modificat.'); redirect('users.php'); }
}
$users=$pdo->query('SELECT * FROM users ORDER BY created_at DESC')->fetchAll(PDO::FETCH_ASSOC);
?>
<?php include '../includes/admin_header.php'; ?>
<h1 class="page-title">Gestionare utilizatori</h1><br>
<div class="table-wrap"><table><tr><th>ID</th><th>Nume</th><th>Email</th><th>Rol</th><th>Status</th><th>Acțiuni</th></tr><?php foreach($users as $u): ?><tr><form method="POST"><td><?= $u['id'] ?><input type="hidden" name="id" value="<?= $u['id'] ?>"></td><td><input name="name" value="<?= h($u['name']) ?>"></td><td><input name="email" value="<?= h($u['email']) ?>"></td><td><select name="role"><option <?= $u['role']=='user'?'selected':'' ?>>user</option><option <?= $u['role']=='admin'?'selected':'' ?>>admin</option></select></td><td><span class="badge <?= $u['status']=='active'?'approved':'rejected' ?>"><?= h($u['status']) ?></span></td><td><button class="btn" type="submit">Salvează</button> <a class="btn btn-orange" href="?toggle=<?= $u['id'] ?>">Blochează/Activează</a> <a class="btn btn-danger" onclick="return confirmDelete()" href="?delete=<?= $u['id'] ?>">Șterge</a></td></form></tr><?php endforeach; ?></table></div>
<?php include '../includes/admin_footer.php'; ?>
