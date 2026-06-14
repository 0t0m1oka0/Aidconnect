<?php require '../includes/config.php'; require '../includes/functions.php'; ?>
<?php
require_admin();
if(isset($_GET['delete'])){ $pdo->prepare('DELETE FROM guides WHERE id=?')->execute([(int)$_GET['delete']]); set_message('Ghidul a fost șters.'); redirect('guides.php'); }
$edit=null; if(isset($_GET['edit'])){ $st=$pdo->prepare('SELECT * FROM guides WHERE id=?'); $st->execute([(int)$_GET['edit']]); $edit=$st->fetch(PDO::FETCH_ASSOC); }
if($_SERVER['REQUEST_METHOD']==='POST'){
    $title=trim($_POST['title']);$category=trim($_POST['category']);$content=trim($_POST['content']);
    if($title===''||$category===''||$content==='') set_message('Completează toate câmpurile.', 'error');
    else if(!empty($_POST['id'])){ $st=$pdo->prepare('UPDATE guides SET title=?,category=?,content=? WHERE id=?'); $st->execute([$title,$category,$content,(int)$_POST['id']]); set_message('Ghidul a fost modificat.'); redirect('guides.php'); }
    else { $st=$pdo->prepare('INSERT INTO guides(title,category,content) VALUES(?,?,?)'); $st->execute([$title,$category,$content]); set_message('Ghidul a fost adăugat.'); redirect('guides.php'); }
}
$items=$pdo->query('SELECT * FROM guides ORDER BY created_at DESC')->fetchAll(PDO::FETCH_ASSOC);
?>
<?php include '../includes/admin_header.php'; ?>
<h1 class="page-title">Gestionare ghiduri</h1><br>
<form method="POST" class="form-box"><input type="hidden" name="id" value="<?= h($edit['id'] ?? '') ?>"><label>Titlu*</label><input name="title" value="<?= h($edit['title'] ?? '') ?>" required><label>Categorie*</label><input name="category" value="<?= h($edit['category'] ?? '') ?>" required><label>Conținut*</label><textarea name="content" required><?= h($edit['content'] ?? '') ?></textarea><button class="btn" type="submit">Salvează</button><?php if($edit): ?> <a class="btn btn-light" href="guides.php">Anulează</a><?php endif; ?></form>
<div class="table-wrap"><table><tr><th>ID</th><th>Titlu</th><th>Categorie</th><th>Acțiuni</th></tr><?php foreach($items as $it): ?><tr><td><?= $it['id'] ?></td><td><?= h($it['title']) ?></td><td><?= h($it['category']) ?></td><td><a class="btn btn-light" href="?edit=<?= $it['id'] ?>">Editează</a> <a class="btn btn-danger" onclick="return confirmDelete()" href="?delete=<?= $it['id'] ?>">Șterge</a></td></tr><?php endforeach; ?></table></div>
<?php include '../includes/admin_footer.php'; ?>
