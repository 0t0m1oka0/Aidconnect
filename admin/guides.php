<?php require '../includes/config.php'; require '../includes/functions.php'; ?>
<?php
require_admin();

function guide_pdf_path($id) {
    return __DIR__ . '/../assets/pdfs/guide-' . (int)$id . '.pdf';
}

if(isset($_GET['delete'])){
    $id = (int)$_GET['delete'];
    $pdo->prepare('DELETE FROM guides WHERE id=?')->execute([$id]);
    $pdf_path = guide_pdf_path($id);
    if (is_file($pdf_path)) {
        unlink($pdf_path);
    }
    set_message('Ghidul a fost șters.');
    redirect('guides.php');
}

$edit = null;
if(isset($_GET['edit'])){
    $st = $pdo->prepare('SELECT * FROM guides WHERE id=?');
    $st->execute([(int)$_GET['edit']]);
    $edit = $st->fetch(PDO::FETCH_ASSOC);
}

if($_SERVER['REQUEST_METHOD']==='POST'){
    $title = trim($_POST['title'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $content = trim($_POST['content'] ?? '');

    if($title==='' || $category==='' || $content===''){
        set_message('Completează toate câmpurile.', 'error');
    } else {
        if(!empty($_POST['id'])){
            $guide_id = (int)$_POST['id'];
            $st = $pdo->prepare('UPDATE guides SET title=?,category=?,content=? WHERE id=?');
            $st->execute([$title,$category,$content,$guide_id]);
            $message = 'Ghidul a fost modificat.';
        } else {
            $st = $pdo->prepare('INSERT INTO guides(title,category,content) VALUES(?,?,?)');
            $st->execute([$title,$category,$content]);
            $guide_id = (int)$pdo->lastInsertId();
            $message = 'Ghidul a fost adăugat.';
        }

        if (!empty($_FILES['pdf_file']['name'])) {
            if ($_FILES['pdf_file']['error'] !== UPLOAD_ERR_OK) {
                set_message('Ghidul a fost salvat, dar fișierul PDF nu a putut fi încărcat.', 'error');
                redirect('guides.php');
            }

            $extension = strtolower(pathinfo($_FILES['pdf_file']['name'], PATHINFO_EXTENSION));
            $signature = file_get_contents($_FILES['pdf_file']['tmp_name'], false, null, 0, 4);
            if ($extension !== 'pdf' || $signature !== '%PDF') {
                set_message('Este permis doar un fișier PDF valid.', 'error');
                redirect('guides.php?edit=' . $guide_id);
            }

            if ($_FILES['pdf_file']['size'] > 10 * 1024 * 1024) {
                set_message('Fișierul PDF trebuie să fie mai mic de 10 MB.', 'error');
                redirect('guides.php?edit=' . $guide_id);
            }

            if (!move_uploaded_file($_FILES['pdf_file']['tmp_name'], guide_pdf_path($guide_id))) {
                set_message('Ghidul a fost salvat, dar fișierul PDF nu a putut fi copiat.', 'error');
                redirect('guides.php?edit=' . $guide_id);
            }
            $message .= ' Fișierul PDF a fost actualizat.';
        }

        set_message($message);
        redirect('guides.php');
    }
}

$items = $pdo->query('SELECT * FROM guides ORDER BY created_at DESC')->fetchAll(PDO::FETCH_ASSOC);
?>
<?php include '../includes/admin_header.php'; ?>
<div class="section-head">
    <div>
        <h1 class="page-title">Gestionare ghiduri IT</h1>
        <p>Administrează cardurile publice și, opțional, încarcă un PDF propriu pentru fiecare ghid.</p>
    </div>
</div>

<form method="POST" enctype="multipart/form-data" class="form-box">
    <input type="hidden" name="id" value="<?= h($edit['id'] ?? '') ?>">
    <label>Titlu*</label>
    <input name="title" value="<?= h($edit['title'] ?? '') ?>" required>

    <label>Categorie*</label>
    <input name="category" value="<?= h($edit['category'] ?? '') ?>" placeholder="Internship, Granturi IT, Proiecte software" required>

    <label>Descriere scurtă*</label>
    <textarea name="content" required><?= h($edit['content'] ?? '') ?></textarea>

    <label>Fișier PDF <?= $edit ? '(opțional - înlocuiește PDF-ul existent)' : '(opțional)' ?></label>
    <input type="file" name="pdf_file" accept="application/pdf,.pdf">
    <p class="small">Dacă nu încarci un fișier, platforma folosește PDF-ul IT standard corespunzător temei.</p><br>

    <button class="btn" type="submit">Salvează</button>
    <?php if($edit): ?> <a class="btn btn-light" href="guides.php">Anulează</a><?php endif; ?>
</form>

<div class="table-wrap">
    <table>
        <tr><th>ID</th><th>Titlu</th><th>Categorie</th><th>PDF propriu</th><th>Acțiuni</th></tr>
        <?php foreach($items as $it): ?>
            <tr>
                <td><?= $it['id'] ?></td>
                <td><?= h($it['title']) ?></td>
                <td><?= h($it['category']) ?></td>
                <td><?= is_file(guide_pdf_path($it['id'])) ? '<span class="badge approved">Da</span>' : '<span class="badge">Standard</span>' ?></td>
                <td>
                    <a class="btn btn-light" href="?edit=<?= $it['id'] ?>">Editează</a>
                    <a class="btn btn-danger" onclick="return confirmDelete()" href="?delete=<?= $it['id'] ?>">Șterge</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>
<?php include '../includes/admin_footer.php'; ?>
