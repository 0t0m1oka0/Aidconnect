<?php
/*
 * Configurație bază de date pentru AidConnect.
 *
 * Local (XAMPP): sunt folosite automat valorile de mai jos.
 * Hosting: creează includes/config.production.php pornind de la
 * includes/config.production.example.php și completează datele primite de la host.
 */

$isLocal = in_array($_SERVER['HTTP_HOST'] ?? '', [
    'localhost',
    '127.0.0.1',
    'localhost:80',
    '127.0.0.1:80',
], true);

if ($isLocal) {
    $host = 'localhost';
    $dbname = 'aidconnect_final';
    $db_user = 'root';
    $db_pass = '';
} else {
    $productionConfig = __DIR__ . '/config.production.php';

    if (!is_file($productionConfig)) {
        http_response_code(500);
        exit('Configurarea bazei de date pentru hosting lipsește.');
    }

    require $productionConfig;
}

try {
    $pdo = new PDO(
        "mysql:host={$host};dbname={$dbname};charset=utf8mb4",
        $db_user,
        $db_pass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $e) {
    error_log('AidConnect database connection error: ' . $e->getMessage());
    http_response_code(500);
    exit('Conexiunea la baza de date nu a putut fi realizată.');
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
