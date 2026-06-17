<?php require 'includes/config.php'; require 'includes/functions.php'; ?>
<?php
if(is_logged()) redirect('dashboard.php');
if($_SERVER['REQUEST_METHOD']==='POST'){
    $name=trim($_POST['name'] ?? '');
    $email=trim($_POST['email'] ?? '');
    $password=$_POST['password'] ?? '';
    $password2=$_POST['password2'] ?? '';
    if($name==='' || !filter_var($email,FILTER_VALIDATE_EMAIL) || strlen($password)<6 || $password!==$password2){
        set_message('Datele introduse nu sunt valide.', 'error');
    } else {
        $stmt=$pdo->prepare('SELECT id FROM users WHERE email=?');
        $stmt->execute([$email]);
        if($stmt->fetch()){
            set_message('Există deja un cont cu acest email.', 'error');
        } else {
            $hash=password_hash($password, PASSWORD_DEFAULT);
            $stmt=$pdo->prepare('INSERT INTO users(name,email,password,role,status) VALUES(?,?,?,?,?)');
            $stmt->execute([$name,$email,$hash,'user','active']);
            set_message('Cont creat cu succes. Te poți autentifica.');
            redirect('login.php');
        }
    }
}
?>
<?php include 'includes/header.php'; ?>
<div class="auth-wrap">
    <div class="auth-info">
        <span class="page-kicker">start here</span>
        <h1>Creează cont</h1>
        <p>Contul permite salvarea oportunităților IT, aplicarea la programe și publicarea propriilor proiecte, internshipuri, traininguri sau profiluri Personal.</p>
    </div>
    <form method="POST" class="form-box" onsubmit="return validateRegister()">
        <label>Nume complet</label><input type="text" name="name" required>
        <label>Email</label><input type="email" name="email" required>
        <label>Parolă</label><input id="password" type="password" name="password" required>
        <label>Confirmă parola</label><input id="password2" type="password" name="password2" required>
        <button class="btn" type="submit">Creează cont</button>
        <a class="btn btn-light" href="login.php">Am deja cont</a>
    </form>
</div>
<?php include 'includes/footer.php'; ?>
