<?php require '../includes/config.php'; require '../includes/functions.php'; ?>
<?php
require_admin();
if(isset($_GET['delete'])){ $pdo->prepare('DELETE FROM organizations WHERE id=?')->execute([(int)$_GET['delete']]); set_message('Organizația a fost ștearsă.'); redirect('organizations.php'); }
$edit=null; if(isset($_GET['edit'])){ $st=$pdo->prepare('SELECT * FROM organizations WHERE id=?'); $st->execute([(int)$_GET['edit']]); $edit=$st->fetch(PDO::FETCH_ASSOC); }
if($_SERVER['REQUEST_METHOD']==='POST'){
    $name=trim($_POST['name']);$type=trim($_POST['type']);$country=trim($_POST['country']);$website=trim($_POST['website']);$email=trim($_POST['email']);$description=trim($_POST['description']);
    if($name===''||$type===''||$country===''||$description==='') set_message('Completează câmpurile obligatorii.', 'error');
    else if(!empty($_POST['id'])){ $st=$pdo->prepare('UPDATE organizations SET name=?,type=?,country=?,website=?,email=?,description=? WHERE id=?'); $st->execute([$name,$type,$country,$website,$email,$description,(int)$_POST['id']]); set_message('Organizația a fost modificată.'); redirect('organizations.php'); }
    else { $st=$pdo->prepare('INSERT INTO organizations(name,type,country,website,email,description) VALUES(?,?,?,?,?,?)'); $st->execute([$name,$type,$country,$website,$email,$description]); set_message('Organizația a fost adăugată.'); redirect('organizations.php'); }
}
$items=$pdo->query('SELECT * FROM organizations ORDER BY name')->fetchAll(PDO::FETCH_ASSOC);
?>
<?php include '../includes/admin_header.php'; ?>
<h1 class="page-title">Gestionare organizații</h1><br>
<form method="POST" class="form-box"><input type="hidden" name="id" value="<?= h($edit['id'] ?? '') ?>"><div class="form-grid"><div><label>Nume*</label><input name="name" value="<?= h($edit['name'] ?? '') ?>" required></div><div><label>Tip*</label><input name="type" value="<?= h($edit['type'] ?? '') ?>" required></div><div><label>Țară*</label><input name="country" value="<?= h($edit['country'] ?? '') ?>" required></div><div><label>Website</label><input name="website" value="<?= h($edit['website'] ?? '') ?>"></div><div><label>Email</label><input name="email" value="<?= h($edit['email'] ?? '') ?>"></div><div class="full"><label>Descriere*</label><textarea name="description" required><?= h($edit['description'] ?? '') ?></textarea></div></div><br><button class="btn" type="submit">Salvează</button><?php if($edit): ?> <a class="btn btn-light" href="organizations.php">Anulează</a><?php endif; ?></form>
<div class="table-wrap"><table><tr><th>ID</th><th>Nume</th><th>Tip</th><th>Țară</th><th>Email</th><th>Acțiuni</th></tr><?php foreach($items as $it): ?><tr><td><?= $it['id'] ?></td><td><?= h($it['name']) ?></td><td><?= h($it['type']) ?></td><td><?= h($it['country']) ?></td><td><?= h($it['email']) ?></td><td><a class="btn btn-light" href="?edit=<?= $it['id'] ?>">Editează</a> <a class="btn btn-danger" onclick="return confirmDelete()" href="?delete=<?= $it['id'] ?>">Șterge</a></td></tr><?php endforeach; ?></table></div>
<?php include '../includes/admin_footer.php'; ?>
