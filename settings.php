<?php
require_once __DIR__ . '/config/database.php';
require_login();

$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('DELETE FROM tareas WHERE usuario_id = :usuario_id AND completada = 1');
    $stmt->execute([':usuario_id' => usuario_id()]);
    $success = true;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TaskFlow - Ajustes</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Symbols+Outlined" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .settings-section {
            background: var(--surface-card);
            border-radius: var(--radius-md);
            box-shadow: var(--shadow-sm);
            margin-bottom: 16px;
            overflow: hidden;
        }
        .settings-header {
            padding: 16px 20px 8px;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.08em;
            color: var(--text-tertiary);
        }
        .settings-item {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 14px 20px;
            text-decoration: none;
            color: var(--text-primary);
            transition: background 0.2s;
            border: none;
            background: none;
            width: 100%;
            text-align: left;
            font-family: inherit;
            font-size: 15px;
            cursor: pointer;
        }
        .settings-item:hover {
            background: var(--surface-dim);
        }
        .settings-item .material-symbols-outlined:first-child {
            color: var(--text-tertiary);
            font-size: 22px;
        }
        .settings-item .arrow {
            margin-left: auto;
            color: var(--text-tertiary);
            font-size: 18px;
        }
        .settings-desc {
            font-size: 12px;
            color: var(--text-tertiary);
        }
        .settings-item-text {
            display: flex;
            flex-direction: column;
            gap: 1px;
        }
    </style>
</head>
<body>
    <div class="app">
        <header class="form-header">
            <div class="form-header-nav">
                <a href="javascript:history.back()" class="icon-btn" aria-label="Atrás">
                    <span class="material-symbols-outlined">arrow_back</span>
                </a>
                <a href="javascript:history.forward()" class="icon-btn" aria-label="Adelante">
                    <span class="material-symbols-outlined">arrow_forward</span>
                </a>
            </div>
            <h1 class="form-title">Ajustes</h1>
        </header>

        <main class="main-content">
            <?php if ($success): ?>
                <div class="alert success">
                    <span class="material-symbols-outlined alert-icon">check_circle</span>
                    Tareas completadas eliminadas correctamente
                </div>
            <?php endif; ?>

            <div class="settings-section">
                <div class="settings-header">GESTIÓN DE DATOS</div>
                <form method="POST" action="settings.php" onsubmit="return confirm('¿Eliminar todas las tareas completadas?')">
                    <button type="submit" class="settings-item">
                        <span class="material-symbols-outlined">cleaning_services</span>
                        <div class="settings-item-text">
                            Limpiar completadas
                            <span class="settings-desc">Elimina todas las tareas completadas</span>
                        </div>
                        <span class="material-symbols-outlined arrow">chevron_right</span>
                    </button>
                </form>
            </div>

            <div class="settings-section">
                <div class="settings-header">INFORMACIÓN</div>
                <div class="settings-item" style="cursor:default">
                    <span class="material-symbols-outlined">info</span>
                    <div class="settings-item-text">
                        Versión
                        <span class="settings-desc">1.0.0</span>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
