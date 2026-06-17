<?php require 'includes/config.php'; require 'includes/functions.php'; require_login(); ?>
<?php
$uid = (int)$_SESSION['user_id'];

if(isset($_GET['delete'])){
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare('DELETE FROM organizations WHERE id=? AND user_id=?');
    $stmt->execute([$id, $uid]);
    set_message('Organizația ta a fost ștearsă.');
    redirect('my_organizations.php');
}

$edit = null;
if(isset($_GET['edit'])){
    $id = (int)$_GET['edit'];
    $stmt = $pdo->prepare('SELECT * FROM organizations WHERE id=? AND user_id=?');
    $stmt->execute([$id, $uid]);
    $edit = $stmt->fetch(PDO::FETCH_ASSOC);
}

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $name = trim($_POST['name'] ?? '');
    $type = trim($_POST['type'] ?? '');
    $country = trim($_POST['country'] ?? '');
    $website = trim($_POST['website'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if($name === '' || $type === '' || $country === '' || $description === ''){
        set_message('Completează câmpurile obligatorii.', 'error');
    } elseif(!empty($_POST['id'])){
        $id = (int)$_POST['id'];
        $stmt = $pdo->prepare('UPDATE organizations SET name=?, type=?, country=?, website=?, email=?, description=?, status="pending" WHERE id=? AND user_id=?');
        $stmt->execute([$name, $type, $country, $website, $email, $description, $id, $uid]);
        set_message('Organizația a fost modificată și trimisă din nou la aprobare.');
        redirect('my_organizations.php');
    } else {
        $stmt = $pdo->prepare('INSERT INTO organizations(name,type,country,website,email,description,status,user_id) VALUES(?,?,?,?,?,? ,"pending",?)');
        $stmt->execute([$name, $type, $country, $website, $email, $description, $uid]);
        set_message('Organizația a fost trimisă la verificare către admin.');
        redirect('my_organizations.php');
    }
}

$stmt = $pdo->prepare('SELECT * FROM organizations WHERE user_id=? ORDER BY created_at DESC');
$stmt->execute([$uid]);
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<?php include 'includes/header.php'; ?>
<div class="section-head">
    <div>
        <h1 class="page-title">Organizații & Personal</h1>
        <p>Adaugă o companie, comunitate IT sau profil de tip Personal. Înregistrarea apare public doar după aprobarea administratorului.</p>
    </div>
    <a class="btn btn-light" href="dashboard.php">Înapoi la contul meu</a>
</div>

<div class="management-block">
    <div class="section-head inner-head">
        <div><h2><?= $edit ? 'Editare companie / profil' : 'Creare companie / profil' ?></h2><p>Completează datele entității IT sau ale persoanei care oferă ori caută o colaborare.</p></div>
    </div>
    <form method="POST" class="form-box">
        <input type="hidden" name="id" value="<?= h($edit['id'] ?? '') ?>">
        <div class="form-grid">
            <div><label>Denumire / Nume persoană*</label><input name="name" value="<?= h($edit['name'] ?? '') ?>" required></div>
            <div><label>Tip*</label><select name="type" required><option value="">Alege tipul</option><?php foreach(['Companie IT','ONG / Comunitate IT','Instituție educațională IT','Finanțator IT','Personal'] as $org_type): ?><option value="<?= h($org_type) ?>" <?= (($edit['type'] ?? '')===$org_type)?'selected':'' ?>><?= h($org_type) ?></option><?php endforeach; ?></select></div>
            <div><label>Țară*</label><input name="country" value="<?= h($edit['country'] ?? '') ?>" required></div>
            <div><label>Website</label><input name="website" value="<?= h($edit['website'] ?? '') ?>" placeholder="https://..."></div>
            <div><label>Email</label><input type="email" name="email" value="<?= h($edit['email'] ?? '') ?>"></div>
            <div class="full"><label>Descriere*</label><textarea name="description" required><?= h($edit['description'] ?? '') ?></textarea></div>
        </div><br>
        <button class="btn" type="submit"><?= $edit ? 'Salvează modificările' : 'Trimite la aprobare' ?></button>
        <?php if($edit): ?><a class="btn btn-light" href="my_organizations.php">Anulează</a><?php endif; ?>
    </form>
</div>

<div class="management-block">
    <div class="section-head inner-head">
        <div><h2>Gestionare companii și profiluri</h2><p>Monitorizează statusul companiilor, comunităților sau profilurilor Personal create de tine.</p></div>
    </div>
    <div class="table-wrap">
        <table>
            <tr><th>Nume</th><th>Tip</th><th>Țară</th><th>Status</th><th>Acțiuni</th></tr>
            <?php foreach($items as $it): ?>
                <tr>
                    <td><?= h($it['name']) ?></td>
                    <td><?= h($it['type']) ?></td>
                    <td><?= h($it['country']) ?></td>
                    <td><span class="badge <?= h($it['status']) ?>"><?= h($it['status']) ?></span></td>
                    <td>
                        <a class="btn btn-light" href="?edit=<?= $it['id'] ?>">Editează</a>
                        <a class="btn btn-danger" onclick="return confirmDelete()" href="?delete=<?= $it['id'] ?>">Șterge</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if(!count($items)): ?><tr><td colspan="5">Nu ai adăugat încă o companie, comunitate sau un profil Personal.</td></tr><?php endif; ?>
        </table>
    </div>
</div>
<?php include 'includes/footer.php'; ?>
