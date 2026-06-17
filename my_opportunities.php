<?php require 'includes/config.php'; require 'includes/functions.php'; require_login(); ?>
<?php
$uid=(int)$_SESSION['user_id'];
$categories=get_categories($pdo);
$organizations=$pdo->query("SELECT * FROM organizations WHERE status='approved' ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);

if(isset($_GET['delete'])){
    $id=(int)$_GET['delete'];
    $stmt=$pdo->prepare('DELETE FROM opportunities WHERE id=? AND user_id=?');
    $stmt->execute([$id,$uid]);
    set_message('Oportunitatea ta a fost ștearsă.');
    redirect('my_opportunities.php');
}

$edit=null;
if(isset($_GET['edit'])){
    $id=(int)$_GET['edit'];
    $stmt=$pdo->prepare('SELECT * FROM opportunities WHERE id=? AND user_id=?');
    $stmt->execute([$id,$uid]);
    $edit=$stmt->fetch(PDO::FETCH_ASSOC);
}

if($_SERVER['REQUEST_METHOD']==='POST'){
    $title=trim($_POST['title']); $category_id=(int)$_POST['category_id']; $organization_id=$_POST['organization_id']!==''?(int)$_POST['organization_id']:null;
    $type=trim($_POST['type']); $region=trim($_POST['region']); $country=trim($_POST['country']); $deadline=$_POST['deadline'] ?: null;
    $budget=trim($_POST['budget']); $description=trim($_POST['description']); $requirements=trim($_POST['requirements']);
    if($title==='' || $category_id<=0 || $type==='' || $region==='' || $country==='' || $description===''){
        set_message('Completează câmpurile obligatorii.', 'error');
    } else if(!empty($_POST['id'])){
        $id=(int)$_POST['id'];
        $stmt=$pdo->prepare('UPDATE opportunities SET title=?,category_id=?,organization_id=?,type=?,region=?,country=?,deadline=?,budget=?,description=?,requirements=?,status="pending" WHERE id=? AND user_id=?');
        $stmt->execute([$title,$category_id,$organization_id,$type,$region,$country,$deadline,$budget,$description,$requirements,$id,$uid]);
        set_message('Oportunitatea a fost modificată și trimisă din nou la aprobare.');
        redirect('my_opportunities.php');
    } else {
        $stmt=$pdo->prepare('INSERT INTO opportunities(title,category_id,organization_id,type,region,country,deadline,budget,description,requirements,status,user_id) VALUES(?,?,?,?,?,?,?,?,?,?,"pending",?)');
        $stmt->execute([$title,$category_id,$organization_id,$type,$region,$country,$deadline,$budget,$description,$requirements,$uid]);
        set_message('Oportunitatea a fost încărcată și așteaptă aprobarea adminului.');
        redirect('my_opportunities.php');
    }
}
$stmt = $pdo->prepare("
    SELECT 
        o.*, 
        c.name AS category,
        org.name AS organization,
        (SELECT COUNT(*) FROM applications a WHERE a.opportunity_id = o.id) AS applications_count,
        (SELECT COUNT(*) FROM applications a WHERE a.opportunity_id = o.id AND a.status = 'sent') AS new_applications_count
    FROM opportunities o
    JOIN categories c ON o.category_id = c.id
    LEFT JOIN organizations org ON o.organization_id = org.id
    WHERE o.user_id = ?
    ORDER BY o.created_at DESC
");
$stmt->execute([$uid]);
$items=$stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<?php include 'includes/header.php'; ?>
<div class="section-head">
    <div>
        <h1 class="page-title">Oportunitățile mele</h1>
        <p>Pagina este împărțită clar în zona de creare și zona de gestionare a oportunităților IT.</p>
    </div>
    <a class="btn btn-light" href="dashboard.php">Înapoi la contul meu</a>
</div>

<div class="management-block">
    <div class="section-head inner-head">
        <div><h2><?= $edit ? 'Editare oportunitate' : 'Creare oportunitate' ?></h2><p>Completează formularul pentru un grant tehnologic, internship, proiect software, training sau voluntariat digital.</p></div>
        <a class="btn btn-light" href="my_organizations.php">Adaugă organizație</a>
    </div>
    <form method="POST" class="form-box">
        <input type="hidden" name="id" value="<?= h($edit['id'] ?? '') ?>">
        <div class="form-grid">
            <div><label>Titlu oportunitate IT*</label><input type="text" name="title" value="<?= h($edit['title'] ?? '') ?>" required></div>
            <div><label>Categorie*</label><select name="category_id" required><option value="">Alege</option><?php foreach($categories as $c): ?><option value="<?= $c['id'] ?>" <?= (($edit['category_id'] ?? '')==$c['id'])?'selected':'' ?>><?= h($c['name']) ?></option><?php endforeach; ?></select></div>
            <div><label>Organizație aprobată</label><select name="organization_id"><option value="">Personal / fără organizație</option><?php foreach($organizations as $org): ?><option value="<?= $org['id'] ?>" <?= (($edit['organization_id'] ?? '')==$org['id'])?'selected':'' ?>><?= h($org['name']) ?></option><?php endforeach; ?></select><p class="small">Dacă organizația nu există, adaug-o mai întâi și așteaptă aprobarea adminului.</p></div>
            <div><label>Tip*</label><select name="type" required><?php foreach(['Grant','Voluntariat','Internship','Proiect','Training'] as $type): ?><option <?= (($edit['type'] ?? '')==$type)?'selected':'' ?>><?= $type ?></option><?php endforeach; ?></select></div>
            <div><label>Regiune*</label><input type="text" name="region" value="<?= h($edit['region'] ?? '') ?>" required></div>
            <div><label>Țară*</label><input type="text" name="country" value="<?= h($edit['country'] ?? '') ?>" required></div>
            <div><label>Deadline</label><input type="date" name="deadline" value="<?= h($edit['deadline'] ?? '') ?>"></div>
            <div><label>Buget</label><input type="text" name="budget" value="<?= h($edit['budget'] ?? '') ?>"></div>
            <div class="full"><label>Descriere*</label><textarea name="description" required><?= h($edit['description'] ?? '') ?></textarea></div>
            <div class="full"><label>Cerințe</label><textarea name="requirements"><?= h($edit['requirements'] ?? '') ?></textarea></div>
        </div><br>
        <button class="btn" type="submit"><?= $edit ? 'Salvează modificările' : 'Trimite oportunitatea IT' ?></button>
        <?php if($edit): ?><a class="btn btn-light" href="my_opportunities.php">Anulează</a><?php endif; ?>
    </form>
</div>

<div class="management-block">
    <div class="section-head inner-head">
        <div><h2>Gestionare oportunități</h2><p>Aici vezi oportunitățile tale, statusul lor și aplicările primite.</p></div>
    </div>
    <div class="table-wrap">
        <table>
            <tr>
                <th>Titlu</th><th>Categorie</th><th>Organizație</th><th>Status</th><th>Deadline</th><th>Aplicări</th><th>Acțiuni</th>
            </tr>
            <?php foreach($items as $it): ?>
                <tr>
                    <td><?= h($it['title']) ?></td>
                    <td><?= h($it['category']) ?></td>
                    <td><?= h($it['organization'] ?: 'Fără') ?></td>
                    <td><span class="badge <?= h($it['status']) ?>"><?= h($it['status']) ?></span></td>
                    <td><?= h($it['deadline']) ?></td>
                    <td>
                        <b><?= (int)$it['applications_count'] ?></b>
                        <?php if((int)$it['new_applications_count'] > 0): ?>
                            <span class="badge sent"><?= (int)$it['new_applications_count'] ?> noi</span>
                        <?php endif; ?>
                        <br><a class="small" href="received_applications.php?opportunity_id=<?= $it['id'] ?>">vezi aplicările</a>
                    </td>
                    <td>
                        <a class="btn btn-light" href="?edit=<?= $it['id'] ?>">Editează</a>
                        <a class="btn btn-light" href="received_applications.php?opportunity_id=<?= $it['id'] ?>">Aplicări</a>
                        <a class="btn btn-danger" onclick="return confirmDelete()" href="?delete=<?= $it['id'] ?>">Șterge</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if(!count($items)): ?><tr><td colspan="7">Nu ai încă oportunități încărcate.</td></tr><?php endif; ?>
        </table>
    </div>
</div>
<?php include 'includes/footer.php'; ?>
