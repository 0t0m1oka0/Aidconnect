<?php
function h($text) {
    return htmlspecialchars($text ?? '', ENT_QUOTES, 'UTF-8');
}

function redirect($path) {
    header('Location: ' . $path);
    exit();
}

function set_message($text, $type = 'success') {
    $_SESSION['message'] = $text;
    $_SESSION['message_type'] = $type;
}

function show_message() {
    if (!empty($_SESSION['message'])) {
        $type = $_SESSION['message_type'] ?? 'success';
        echo '<div class="alert alert-' . h($type) . '">' . h($_SESSION['message']) . '</div>';
        unset($_SESSION['message'], $_SESSION['message_type']);
    }
}

function is_logged() {
    return isset($_SESSION['user_id']);
}

function is_admin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function require_login() {
    if (!is_logged()) {
        set_message('Pentru această acțiune trebuie să te autentifici.', 'error');
        redirect('login.php');
    }
}

function require_admin() {
    if (!is_admin()) {
        set_message('Acces permis doar administratorului.', 'error');
        redirect('../login.php');
    }
}

function active_link($page) {
    $current = basename($_SERVER['PHP_SELF']);
    return $current === $page ? 'active' : '';
}

function get_categories($pdo) {
    return $pdo->query('SELECT * FROM categories ORDER BY name')->fetchAll(PDO::FETCH_ASSOC);
}

function count_table($pdo, $table) {
    return (int)$pdo->query('SELECT COUNT(*) FROM ' . $table)->fetchColumn();
}

function user_name() {
    return $_SESSION['name'] ?? 'Utilizator';
}
?>
