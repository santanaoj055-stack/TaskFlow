<?php
require_once __DIR__ . '/config/database.php';

if (usuario_autenticado()) {
    header('Location: index.php');
    exit;
}

$error = '';
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmar = $_POST['confirmar_password'] ?? '';

    if ($nombre === '' || $email === '' || $password === '') {
        $error = 'Todos los campos son obligatorios.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Correo electrónico inválido.';
    } elseif (strlen($password) < 6) {
        $error = 'La contraseña debe tener al menos 6 caracteres.';
    } elseif ($password !== $confirmar) {
        $error = 'Las contraseñas no coinciden.';
    } else {
        $stmt = $pdo->prepare('SELECT id FROM usuarios WHERE email = :email');
        $stmt->execute([':email' => $email]);
        if ($stmt->fetch()) {
            $error = 'El correo ya está registrado.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare('INSERT INTO usuarios (nombre, email, password) VALUES (:nombre, :email, :password)');
            $stmt->execute([':nombre' => $nombre, ':email' => $email, ':password' => $hash]);
            $_SESSION['usuario_id'] = (int) $pdo->lastInsertId();
            $_SESSION['usuario_nombre'] = $nombre;
            header('Location: index.php');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TaskFlow - Crear Cuenta</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Symbols+Outlined" rel="stylesheet">
    <link rel="icon" type="image/svg+xml" href="assets/logo.svg">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .auth-logo img { width: 48px; height: 48px; display: block; margin: 0 auto 8px; }
        .auth-container {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 24px 0;
        }
        .auth-logo {
            text-align: center;
            margin-bottom: 32px;
        }
        .auth-logo p {
            font-size: 14px;
            color: var(--text-tertiary);
            margin-top: 4px;
        }
        .auth-card {
            background: var(--surface-card);
            padding: 32px 24px;
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-sm);
        }
        .auth-title {
            font-size: 22px;
            font-weight: 700;
            text-align: center;
            margin-bottom: 4px;
        }
        .auth-subtitle {
            font-size: 14px;
            color: var(--text-tertiary);
            text-align: center;
            margin-bottom: 24px;
        }
        .auth-link {
            text-align: center;
            margin-top: 20px;
            font-size: 14px;
            color: var(--text-secondary);
        }
        .auth-link a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
        }
        .auth-link a:hover {
            text-decoration: underline;
        }
        .auth-card .input-with-icon input {
            background: #fff;
            border: 2px solid var(--border);
        }
        .auth-card .input-with-icon input:focus {
            border-color: var(--primary);
        }
    </style>
</head>
<body>
    <div class="app">
        <div class="auth-container">
            <div class="auth-logo">
                <img src="assets/logo.svg" alt="TaskFlow">
                <p>Organiza tu día, alcanza tus metas</p>
            </div>
            <div class="auth-card">
                <h2 class="auth-title">Crear Cuenta</h2>
                <p class="auth-subtitle">Regístrate para empezar a gestionar tus tareas</p>

                <?php if ($error): ?>
                    <div class="alert error">
                        <span class="material-symbols-outlined alert-icon">error</span>
                        <?= htmlspecialchars($error) ?>
                    </div>
                <?php endif; ?>

                <form method="POST" class="task-form" style="box-shadow:none;padding:0">
                    <div class="form-group">
                        <label for="nombre">Nombre completo</label>
                        <div class="input-with-icon">
                            <span class="material-symbols-outlined input-icon">person</span>
                            <input type="text"name="nombre" id="nombre" required
                                   placeholder="Tu nombre completo"
                                   value="<?= htmlspecialchars($_POST['nombre'] ?? '') ?>">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="email">Correo electrónico</label>
                        <div class="input-with-icon">
                            <span class="material-symbols-outlined input-icon">mail</span>
                            <input type="email" name="email" id="email" required
                                   placeholder="Tu correo@email.com"
                                   value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="password">Contraseña</label>
                        <div class="input-with-icon">
                            <span class="material-symbols-outlined input-icon">lock</span>
                            <input type="password" name="password" id="password" required minlength="6"
                                   placeholder="Tu contraseña">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="confirmar_password">Confirmar contraseña</label>
                        <div class="input-with-icon">
                            <span class="material-symbols-outlined input-icon">lock</span>
                            <input type="password" name="confirmar_password" id="confirmar_password" required minlength="6"
                                   placeholder="Confirma tu contraseña">
                        </div>
                    </div>
                    <div class="form-actions" style="flex-direction:column">
                        <button type="submit" class="btn btn-primary" style="flex:none;width:100%">
                            <span class="material-symbols-outlined btn-icon">person_add</span>
                            Crear cuenta
                        </button>
                    </div>
                </form>

                <div class="auth-link">
                    ¿Ya tienes cuenta? <a href="login.php">Iniciar Sesión</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
