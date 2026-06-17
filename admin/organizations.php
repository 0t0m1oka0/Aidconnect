<?php require '../includes/config.php'; require '../includes/functions.php'; ?>
<?php
require_admin();
if(isset($_GET['delete'])){
    $pdo->prepare('DELETE FROM organizations WHERE id=?')->execute([(int)$_GET['delete']]);
    set_message('Organizația a fost ștearsă.');
    redirect('organizations.php');
}
if(isset($_GET['approve'])){
    $pdo->prepare("UPDATE organizations SET status='approved' WHERE id=?")->execute([(int)$_GET['approve']]);
    set_message('Organizația a fost aprobată.');
    redirect('organizations.php');
}
if(isset($_GET['reject'])){
    $pdo->prepare("UPDATE organizations SET status='rejected' WHERE id=?")->execute([(int)$_GET['reject']]);
    set_message('Organizația a fost respinsă.');
    redirect('organizations.php');
}

$edit=null;
if(isset($_GET['edit'])){
    $st=$pdo->prepare('SELECT * FROM organizations WHERE id=?');
    $st->execute([(int)$_GET['edit']]);
    $edit=$st->fetch(PDO::FETCH_ASSOC);
}

if($_SERVER['REQUEST_METHOD']==='POST'){
    $name=trim($_POST['name']);
    $type=trim($_POST['type']);
    $country=trim($_POST['country']);
    $website=trim($_POST['website']);
    $email=trim($_POST['email']);
    $description=trim($_POST['description']);
    $status=$_POST['status'] ?? 'approved';
    if($name===''||$type===''||$country===''||$description===''){
        set_message('Completează câmpurile obligatorii.', 'error');
    } else if(!empty($_POST['id'])){
        $st=$pdo->prepare('UPDATE organizations SET name=?,type=?,country=?,website=?,email=?,description=?,status=? WHERE id=?');
        $st->execute([$name,$type,$country,$website,$email,$description,$status,(int)$_POST['id']]);
        set_message('Organizația a fost modificată.');
        redirect('organizations.php');
    } else {
        $st=$pdo->prepare('INSERT INTO organizations(name,type,country,website,email,description,status,user_id) VALUES(?,?,?,?,?,?,?,NULL)');
        $st->execute([$name,$type,$country,$website,$email,$description,$status]);
        set_message('Organizația a fost adăugată.');
        redirect('organizations.php');
    }
}

$filter = $_GET['status'] ?? '';
$where = $filter ? 'WHERE org.status=?' : '';
$items_stmt=$pdo->prepare("SELECT org.*, u.name AS owner FROM organizations org LEFT JOIN users u ON org.user_id=u.id $where ORDER BY org.created_at DESC, org.name");
$items_stmt->execute($filter ? [$filter] : []);
$items=$items_stmt->fetchAll(PDO::FETCH_ASSOC);
$pending=(int)$pdo->query("SELECT COUNT(*) FROM organizations WHERE status='pending'")->fetchColumn();
?>
<?php include '../includes/admin_header.php'; ?>
<div class="section-head"><div><h1 class="page-title">Gestionare organizații & Personal</h1><p>Aprobă companii, comunități IT și profiluri Personal adăugate de utilizatori.</p></div></div>
<form method="POST" class="form-box">
    <h3><?= $edit ? 'Editează companie / profil' : 'Adaugă companie / profil' ?></h3><br>
    <input type="hidden" name="id" value="<?= h($edit['id'] ?? '') ?>">
    <div class="form-grid">
        <div><label>Nume*</label><input name="name" value="<?= h($edit['name'] ?? '') ?>" required></div>
        <div><label>Tip*</label><select name="type" required><option value="">Alege tipul</option><?php foreach(['Companie IT','ONG / Comunitate IT','Instituție educațională IT','Finanțator IT','Personal'] as $org_type): ?><option value="<?= h($org_type) ?>" <?= (($edit['type'] ?? '')===$org_type)?'selected':'' ?>><?= h($org_type) ?></option><?php endforeach; ?></select></div>
        <div><label>Țară*</label><input name="country" value="<?= h($edit['country'] ?? '') ?>" required></div>
        <div><label>Website</label><input name="website" value="<?= h($edit['website'] ?? '') ?>"></div>
        <div><label>Email</label><input name="email" value="<?= h($edit['email'] ?? '') ?>"></div>
        <div><label>Status</label><select name="status"><?php foreach(['pending','approved','rejected'] as $s): ?><option <?= (($edit['status'] ?? 'approved')==$s)?'selected':'' ?>><?= $s ?></option><?php endforeach; ?></select></div>
        <div class="full"><label>Descriere*</label><textarea name="description" required><?= h($edit['description'] ?? '') ?></textarea></div>
    </div><br>
    <button class="btn" type="submit">Salvează</button>
    <?php if($edit): ?> <a class="btn btn-light" href="organizations.php">Anulează</a><?php endif; ?>
</form>
<div class="card-actions">
    <a class="btn btn-light" href="organizations.php">Toate</a>
    <a class="btn btn-light" href="?status=pending">În așteptare (<?= $pending ?>)</a>
    <a class="btn btn-light" href="?status=approved">Aprobate</a>
    <a class="btn btn-light" href="?status=rejected">Respinse</a>
</div>
<div class="table-wrap">
    <table>
        <tr><th>ID</th><th>Nume</th><th>Tip</th><th>Țară</th><th>Owner</th><th>Status</th><th>Email</th><th>Acțiuni</th></tr>
        <?php foreach($items as $it): ?>
            <tr>
                <td><?= $it['id'] ?></td>
                <td><?= h($it['name']) ?></td>
                <td><?= h($it['type']) ?></td>
                <td><?= h($it['country']) ?></td>
                <td><?= h($it['owner'] ?: 'Admin') ?></td>
                <td><span class="badge <?= h($it['status']) ?>"><?= h($it['status']) ?></span></td>
                <td><?= h($it['email']) ?></td>
                <td class="admin-actions">
                    <a class="btn btn-light" href="?edit=<?= $it['id'] ?>">Editează</a>
                    <a class="btn btn-blue" href="?approve=<?= $it['id'] ?>">Aprobă</a>
                    <a class="btn btn-orange" href="?reject=<?= $it['id'] ?>">Respinge</a>
                    <a class="btn btn-danger" onclick="return confirmDelete()" href="?delete=<?= $it['id'] ?>">Șterge</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>
<?php include '../includes/admin_footer.php'; ?>
