<?php


declare(strict_types=1);

session_start();


define('DB_HOST', 'localhost');
define('DB_NAME', 'primeelectro_db');
define('DB_USER', 'root');
define('DB_PASS', ''); 


define('UPLOAD_DIR', __DIR__ . '/img/productos/');
define('UPLOAD_WEBPATH', '/img/productos/'); 


date_default_timezone_set('America/Los_Angeles');

try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    
    die("Error de conexión a la base de datos: " . $e->getMessage());
}


function is_logged_in(): bool {
    return !empty($_SESSION['user_id']);
}

function is_admin(): bool {
    return (isset($_SESSION['rol']) && $_SESSION['rol'] === 'admin');
}

function require_login(): void {
    if (!is_logged_in()) {
        header('Location: login.php');
        exit;
    }
}

function require_admin(): void {
    if (!is_admin()) {
        header('Location: index.php');
        exit;
    }
}


function e(string $s): string {
    return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}