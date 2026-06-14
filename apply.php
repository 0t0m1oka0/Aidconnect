<?php require 'includes/config.php'; require 'includes/functions.php'; require_login(); ?>
<?php
$uid=(int)$_SESSION['user_id'];
$id=(int)($_GET['id'] ?? $_POST['opportunity_id'] ?? 0);
$stmt=$pdo->prepare("SELECT * FROM opportunities WHERE id=? AND status='approved'");
$stmt->execute([$id]);
$opp=$stmt->fetch(PDO::FETCH_ASSOC);
if(!$opp){ set_message('Oportunitatea nu există sau nu este aprobată.', 'error'); redirect('opportunities.php'); }
if (!empty($opp['user_id']) && (int)$opp['user_id'] === $uid) {
    set_message('Nu poți aplica la propria oportunitate. Poți gestiona aplicările primite aici.', 'info');
    redirect('received_applications.php?opportunity_id=' . $id);
}

$already = $pdo->prepare('SELECT * FROM applications WHERE user_id = ? AND opportunity_id = ?');
$already->execute([$uid, $id]);
$existing_application = $already->fetch(PDO::FETCH_ASSOC);
if($_SERVER['REQUEST_METHOD']==='POST'){

if ($existing_application) {
    set_message('Ai aplicat deja la această oportunitate.', 'error');
    redirect('dashboard.php');
}

    $message=trim($_POST['message'] ?? '');
    if(strlen($message)<10){
        set_message('Mesajul de aplicare trebuie să aibă minimum 10 caractere.', 'error');
    } else {
        try{
            $stmt=$pdo->prepare('INSERT INTO applications(user_id,opportunity_id,message) VALUES(?,?,?)');
            $stmt->execute([$uid,$id,$message]);
            set_message('Aplicarea a fost trimisă.');
            redirect('dashboard.php');
        } catch(PDOException $e){
            set_message('Ai aplicat deja la această oportunitate.', 'error');
        }
    }
}
?>
<?php include 'includes/header.php'; ?>
<div class="grid-2">
    <div class="card"><h1>Aplicare</h1><p><b><?= h($opp['title']) ?></b></p><p><?= h($opp['description']) ?></p></div>
<form method="POST" class="form-box">
    <input type="hidden" name="opportunity_id" value="<?= $id ?>">

    <?php if($existing_application): ?>
        <div class="alert alert-info">
            Ai aplicat deja la această oportunitate. Status: 
            <b><?= h($existing_application['status']) ?></b>
        </div>

        <a class="btn btn-light" href="opportunity.php?id=<?= $id ?>">Înapoi</a>
    <?php else: ?>
        <label>Mesaj de aplicare</label>

        <textarea 
            name="message" 
            required 
            placeholder="Descrie pe scurt de ce te interesează această oportunitate"
        ></textarea>

        <button class="btn" type="submit">Trimite aplicarea</button>
        <a class="btn btn-light" href="opportunity.php?id=<?= $id ?>">Anulează</a>
    <?php endif; ?>
</form>    
</div>
<?php include 'includes/footer.php'; ?>
