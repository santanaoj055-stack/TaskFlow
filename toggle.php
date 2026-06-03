<?php
require_once __DIR__ . '/config/database.php';
require_login();

$id = (int) ($_GET['id'] ?? 0);

$stmt = $pdo->prepare('UPDATE tareas SET completada = NOT completada WHERE id = :id AND usuario_id = :usuario_id');
$stmt->execute([':id' => $id, ':usuario_id' => usuario_id()]);

header('Location: index.php');
exit;
