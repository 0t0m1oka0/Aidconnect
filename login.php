<?php require 'includes/config.php'; require 'includes/functions.php'; ?>
<?php
if(is_logged()) redirect(is_admin() ? 'admin/index.php' : 'dashboard.php');
if($_SERVER['REQUEST_METHOD']==='POST'){
    $login=trim($_POST['login'] ?? '');
    $password=$_POST['password'] ?? '';
    if($login==='' || $password===''){
        set_message('Completează loginul și parola.', 'error');
    } else {
        if($login === 'admin'){
            $stmt=$pdo->prepare("SELECT * FROM users WHERE username=? AND role='admin' LIMIT 1");
            $stmt->execute([$login]);
        } else {
            if(!filter_var($login, FILTER_VALIDATE_EMAIL)){
                set_message('Utilizatorii simpli se autentifică doar cu email și parolă. Pentru admin folosește loginul admin.', 'error');
                include 'includes/header.php';
                echo '<div class="card"><a class="btn" href="login.php">Înapoi</a></div>';
                include 'includes/footer.php';
                exit();
            }
            $stmt=$pdo->prepare('SELECT * FROM users WHERE email=? LIMIT 1');
            $stmt->execute([$login]);
        }
        $user=$stmt->fetch(PDO::FETCH_ASSOC);
        if($user && password_verify($password, $user['password'])){
            if($user['status']!=='active'){
                set_message('Contul este blocat.', 'error');
            } else {
                $_SESSION['user_id']=$user['id'];
                $_SESSION['name']=$user['name'];
                $_SESSION['email']=$user['email'];
                $_SESSION['role']=$user['role'];
                redirect($user['role']==='admin' ? 'admin/index.php' : 'dashboard.php');
            }
        } else {
            set_message('Date de autentificare incorecte.', 'error');
        }
    }
}
?>
<?php include 'includes/header.php'; ?>
<div class="auth-wrap">
    <div class="auth-info">
        <span class="page-kicker">welcome back</span>
        <h1>Autentificare</h1>
        <p>Intră în cont ca să salvezi oportunități IT, să aplici și să gestionezi proiectele, companiile sau profilul tău. Administratorul intră cu loginul <b>admin</b>.</p>
    </div>
    <form method="POST" class="form-box">
        <label>Email utilizator / admin</label><input type="text" name="login" placeholder="ex: demo@aidconnect.local" required>
        <label>Parolă</label><input type="password" name="password" required>
        <button class="btn" type="submit">Autentificare</button>
        <a class="btn btn-light" href="register.php">Înregistrare</a>
    </form>
</div>
<?php include 'includes/footer.php'; ?>
