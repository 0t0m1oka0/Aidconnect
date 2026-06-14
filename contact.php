<?php require 'includes/config.php'; require 'includes/functions.php'; ?>
<?php
if($_SERVER['REQUEST_METHOD']==='POST'){
    $name=trim($_POST['name'] ?? '');
    $email=trim($_POST['email'] ?? '');
    $subject=trim($_POST['subject'] ?? '');
    $message=trim($_POST['message'] ?? '');
    if($name==='' || !filter_var($email,FILTER_VALIDATE_EMAIL) || $subject==='' || strlen($message)<10){
        set_message('Completează corect toate câmpurile formularului.', 'error');
    } else {
        $stmt=$pdo->prepare('INSERT INTO contact_messages(name,email,subject,message) VALUES(?,?,?,?)');
        $stmt->execute([$name,$email,$subject,$message]);
        set_message('Mesajul a fost trimis cu succes.');
        redirect('contact.php');
    }
}
?>
<?php include 'includes/header.php'; ?>
<div class="grid-2">
    <div class="card">
        <h1>Contact</h1>
        <p>Trimite un mesaj pentru întrebări despre oportunități, cont sau colaborare.</p><br>
        <p><b>Email:</b> contact@aidconnect.local</p>
        <p><b>Program:</b> Luni - Vineri, 09:00 - 18:00</p>
    </div>
    <form method="POST" class="form-box" onsubmit="return validateContact()">
        <label>Nume</label><input id="contact_name" type="text" name="name" required>
        <label>Email</label><input id="contact_email" type="email" name="email" required>
        <label>Subiect</label><input type="text" name="subject" required>
        <label>Mesaj</label><textarea id="contact_message" name="message" required></textarea>
        <button class="btn" type="submit">Trimite mesajul</button>
    </form>
</div>
<?php include 'includes/footer.php'; ?>
