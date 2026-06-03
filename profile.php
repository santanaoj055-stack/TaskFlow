<?php
require_once __DIR__ . '/config/database.php';
require_login();

$uid = usuario_id();
$total = $pdo->prepare('SELECT COUNT(*) FROM tareas WHERE usuario_id = :uid');
$total->execute([':uid' => $uid]);
$total = $total->fetchColumn();

$completadas = $pdo->prepare('SELECT COUNT(*) FROM tareas WHERE usuario_id = :uid AND completada = 1');
$completadas->execute([':uid' => $uid]);
$completadas = $completadas->fetchColumn();
$pendientes = $total - $completadas;
$porcentaje = $total > 0 ? round($completadas / $total * 100) : 0;

$alta = $pdo->prepare("SELECT COUNT(*) FROM tareas WHERE usuario_id = :uid AND prioridad = 'alta' AND completada = 0");
$alta->execute([':uid' => $uid]);
$alta = $alta->fetchColumn();

$media = $pdo->prepare("SELECT COUNT(*) FROM tareas WHERE usuario_id = :uid AND prioridad = 'media' AND completada = 0");
$media->execute([':uid' => $uid]);
$media = $media->fetchColumn();

$baja = $pdo->prepare("SELECT COUNT(*) FROM tareas WHERE usuario_id = :uid AND prioridad = 'baja' AND completada = 0");
$baja->execute([':uid' => $uid]);
$baja = $baja->fetchColumn();

$vencidas = $pdo->prepare("SELECT COUNT(*) FROM tareas WHERE usuario_id = :uid AND completada = 0 AND fecha_vencimiento IS NOT NULL AND fecha_vencimiento < CURDATE()");
$vencidas->execute([':uid' => $uid]);
$vencidas = $vencidas->fetchColumn();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TaskFlow - Perfil</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Symbols+Outlined" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .profile-header {
            text-align: center;
            padding: 24px 0 32px;
        }
        .profile-avatar {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: var(--primary-light);
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 12px;
            font-size: 36px;
        }
        .profile-name {
            font-size: 20px;
            font-weight: 700;
        }
        .profile-email {
            font-size: 14px;
            color: var(--text-tertiary);
        }
        .profile-stats {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 12px;
            margin-bottom: 24px;
        }
        .profile-stat {
            background: var(--surface-card);
            padding: 16px 8px;
            border-radius: var(--radius-md);
            text-align: center;
            box-shadow: var(--shadow-sm);
        }
        .profile-stat-value {
            font-size: 24px;
            font-weight: 700;
            color: var(--primary);
        }
        .profile-stat-label {
            font-size: 11px;
            color: var(--text-tertiary);
            margin-top: 2px;
        }
        .profile-stat.red .profile-stat-value { color: var(--danger); }
        .profile-stat.green .profile-stat-value { color: var(--success); }

        .progress-ring {
            width: 120px;
            height: 120px;
            margin: 0 auto 24px;
            position: relative;
        }
        .progress-ring svg {
            transform: rotate(-90deg);
        }
        .progress-ring circle {
            fill: none;
            stroke-width: 8;
        }
        .progress-ring .bg {
            stroke: var(--surface-dim);
        }
        .progress-ring .fill {
            stroke: var(--primary);
            stroke-linecap: round;
        }
        .progress-ring .center-text {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            text-align: center;
        }
        .progress-ring .center-text span {
            display: block;
            font-size: 28px;
            font-weight: 700;
            color: var(--text-primary);
        }
        .progress-ring .center-text small {
            font-size: 12px;
            color: var(--text-tertiary);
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
            <h1 class="form-title">Perfil</h1>
        </header>

        <main class="main-content">
            <div class="profile-header">
                <div class="profile-avatar">
                    <span class="material-symbols-outlined">person</span>
                </div>
                <div class="profile-name">Usuario</div>
                <div class="profile-email">usuario@taskflow.app</div>
            </div>

            <div class="progress-ring">
                <svg viewBox="0 0 120 120">
                    <circle class="bg" cx="60" cy="60" r="50"/>
                    <circle class="fill" cx="60" cy="60" r="50"
                        stroke-dasharray="314.16" stroke-dashoffset="<?= 314.16 - ($porcentaje / 100) * 314.16 ?>"/>
                </svg>
                <div class="center-text">
                    <span><?= $porcentaje ?>%</span>
                    <small>completado</small>
                </div>
            </div>

            <div class="profile-stats">
                <div class="profile-stat green">
                    <div class="profile-stat-value"><?= $completadas ?></div>
                    <div class="profile-stat-label">Completadas</div>
                </div>
                <div class="profile-stat">
                    <div class="profile-stat-value"><?= $pendientes ?></div>
                    <div class="profile-stat-label">Pendientes</div>
                </div>
                <div class="profile-stat red">
                    <div class="profile-stat-value"><?= $vencidas ?></div>
                    <div class="profile-stat-label">Vencidas</div>
                </div>
            </div>

            <div class="stats-row" style="margin-bottom:24px">
                <div class="stat-card">
                    <span class="material-symbols-outlined stat-icon" style="color:var(--danger)">priority_high</span>
                    <div class="stat-info">
                        <span class="stat-value"><?= $alta ?></span>
                        <span class="stat-label">Prioridad alta</span>
                    </div>
                </div>
                <div class="stat-card">
                    <span class="material-symbols-outlined stat-icon" style="color:var(--warning)">remove</span>
                    <div class="stat-info">
                        <span class="stat-value"><?= $media ?></span>
                        <span class="stat-label">Prioridad media</span>
                    </div>
                </div>
                <div class="stat-card">
                    <span class="material-symbols-outlined stat-icon" style="color:var(--text-tertiary)">arrow_downward</span>
                    <div class="stat-info">
                        <span class="stat-value"><?= $baja ?></span>
                        <span class="stat-label">Prioridad baja</span>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
