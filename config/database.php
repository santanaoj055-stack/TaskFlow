<?php

session_start();

$host = getenv('DB_HOST') ?: 'localhost';
$dbname = getenv('DB_NAME') ?: 'tareas_app';
$username = getenv('DB_USER') ?: 'root';
$password = getenv('DB_PASS') ?: '120104sS';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $e) {
    die('Error de conexión: ' . $e->getMessage());
}

function usuario_autenticado(): bool {
    return isset($_SESSION['usuario_id']);
}

function usuario_id(): int {
    return (int) ($_SESSION['usuario_id'] ?? 0);
}

function usuario_nombre(): string {
    return $_SESSION['usuario_nombre'] ?? '';
}

function require_login(): void {
    if (!usuario_autenticado()) {
        header('Location: login.php');
        exit;
    }
}
