<?php
require_once __DIR__ . '/config/database.php';

if (!usuario_autenticado()) {
    header('Location: welcome.php');
    exit;
}

$usuario_id = usuario_id();
$filtro = $_GET['filtro'] ?? 'todas';

$sql = 'SELECT * FROM tareas WHERE usuario_id = :usuario_id';
$params = [':usuario_id' => $usuario_id];

if ($filtro === 'pendientes') {
    $sql .= ' AND completada = 0';
} elseif ($filtro === 'completadas') {
    $sql .= ' AND completada = 1';
}

$sql .= ' ORDER BY completada ASC, FIELD(prioridad, "alta", "media", "baja"), fecha_vencimiento ASC, creada_en DESC';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$tareas = $stmt->fetchAll();

$total = count($tareas);
$pendientes = 0;
foreach ($tareas as $t) {
    if (!$t['completada']) $pendientes++;
}
$completadas = $total > 0 ? round(($total - $pendientes) / $total * 100) : 0;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TaskFlow - Gestor de Tareas</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Symbols+Outlined" rel="stylesheet">
    <link rel="icon" type="image/svg+xml" href="assets/logo.svg">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .user-info {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            color: var(--text-secondary);
        }
        .user-info .user-name {
            font-weight: 600;
            color: var(--text-primary);
        }
        .user-info a {
            color: var(--text-tertiary);
            text-decoration: none;
            display: flex;
            align-items: center;
        }
        .user-info a:hover {
            color: var(--danger);
        }
    </style>
</head>
<body>
    <div class="app">
        <header class="app-header">
            <div class="header-top">
                <img src="assets/logo.svg" alt="TaskFlow" class="logo" style="width:28px;height:28px">
                <div class="form-header-nav">
                    <a href="javascript:history.back()" class="icon-btn" aria-label="Atrás">
                        <span class="material-symbols-outlined">arrow_back</span>
                    </a>
                    <a href="javascript:history.forward()" class="icon-btn" aria-label="Adelante">
                        <span class="material-symbols-outlined">arrow_forward</span>
                    </a>
                </div>
                <div class="header-actions">
                    <a href="search.php" class="icon-btn" aria-label="Buscar"><span class="material-symbols-outlined">search</span></a>
                    <a href="settings.php" class="icon-btn" aria-label="Ajustes"><span class="material-symbols-outlined">settings</span></a>
                </div>
            </div>
            <div class="header-greeting">
                <div class="user-info">
                    <span class="material-symbols-outlined" style="font-size:20px;color:var(--primary)">account_circle</span>
                    <span class="user-name"><?= htmlspecialchars(usuario_nombre()) ?></span>
                    <a href="logout.php" title="Cerrar sesión"><span class="material-symbols-outlined">logout</span></a>
                </div>
                <h2>Hola, ¿qué haremos hoy?</h2>
                <p class="task-summary">Tienes <strong><?= $pendientes ?></strong> tarea<?= $pendientes !== 1 ? 's' : '' ?> para completar hoy</p>
            </div>
        </header>

        <main class="main-content">
            <nav class="filter-pills">
                <a href="?filtro=todas" class="pill <?= $filtro === 'todas' ? 'active' : '' ?>">Todas</a>
                <a href="?filtro=pendientes" class="pill <?= $filtro === 'pendientes' ? 'active' : '' ?>">Pendientes</a>
                <a href="?filtro=completadas" class="pill <?= $filtro === 'completadas' ? 'active' : '' ?>">Completadas</a>
            </nav>

            <?php if (empty($tareas)): ?>
                <div class="empty-state">
                    <span class="material-symbols-outlined empty-icon">check_circle</span>
                    <h3>Todo bajo control</h3>
                    <p>No tienes tareas <?= $filtro !== 'todas' ? $filtro : '' ?>. ¡Empieza creando una nueva para mantener tu ritmo!</p>
                    <a href="create.php" class="btn btn-primary">+ Nueva Tarea</a>
                </div>
            <?php else: ?>
                <div class="task-list">
                    <?php foreach ($tareas as $tarea): ?>
                        <div class="task-card <?= $tarea['completada'] ? 'completed' : '' ?>">
                            <button class="task-check" onclick="window.location.href='toggle.php?id=<?= $tarea['id'] ?>'">
                                <span class="material-symbols-outlined <?= $tarea['completada'] ? 'checked' : '' ?>">
                                    <?= $tarea['completada'] ? 'check_circle' : 'radio_button_unchecked' ?>
                                </span>
                            </button>
                            <div class="task-body">
                                <div class="task-header">
                                    <h3 class="task-title"><?= htmlspecialchars($tarea['titulo']) ?></h3>
                                    <div class="task-actions">
                                        <a href="edit.php?id=<?= $tarea['id'] ?>" class="icon-btn-sm" aria-label="Editar">
                                            <span class="material-symbols-outlined">edit</span>
                                        </a>
                                        <a href="delete.php?id=<?= $tarea['id'] ?>" class="icon-btn-sm danger" aria-label="Eliminar" onclick="return confirm('¿Eliminar esta tarea?')">
                                            <span class="material-symbols-outlined">delete</span>
                                        </a>
                                    </div>
                                </div>
                                <?php if ($tarea['descripcion']): ?>
                                    <p class="task-desc"><?= nl2br(htmlspecialchars($tarea['descripcion'])) ?></p>
                                <?php endif; ?>
                                <div class="task-meta">
                                    <?php if ($tarea['fecha_vencimiento']): ?>
                                        <span class="meta-item">
                                            <span class="material-symbols-outlined meta-icon">calendar_today</span>
                                            <?= htmlspecialchars($tarea['fecha_vencimiento']) ?>
                                        </span>
                                    <?php endif; ?>
                                    <span class="priority-badge <?= $tarea['prioridad'] ?>"><?= $tarea['prioridad'] ?></span>
                                    <span class="status-badge <?= $tarea['completada'] ? 'done' : 'pending' ?>">
                                        <?= $tarea['completada'] ? 'Completada' : 'Pendiente' ?>
                                    </span>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <?php if ($total > 0): ?>
                    <div class="stats-row">
                        <div class="stat-card">
                            <span class="material-symbols-outlined stat-icon">trending_up</span>
                            <div class="stat-info">
                                <span class="stat-value"><?= $completadas ?>%</span>
                                <span class="stat-label">Completado</span>
                            </div>
                            <div class="progress-bar">
                                <div class="progress-fill" style="width: <?= $completadas ?>%"></div>
                            </div>
                        </div>
                        <div class="stat-card">
                            <span class="material-symbols-outlined stat-icon">bolt</span>
                            <div class="stat-info">
                                <span class="stat-value"><?= $total ?></span>
                                <span class="stat-label">Total tareas</span>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </main>

        <nav class="bottom-nav">
            <a href="index.php" class="nav-item active">
                <span class="material-symbols-outlined">checklist</span>
                <span>Tareas</span>
            </a>
            <a href="calendar.php" class="nav-item">
                <span class="material-symbols-outlined">calendar_today</span>
                <span>Calendario</span>
            </a>
            <a href="focus.php" class="nav-item">
                <span class="material-symbols-outlined">timer</span>
                <span>Enfoque</span>
            </a>
            <a href="profile.php" class="nav-item">
                <span class="material-symbols-outlined">person</span>
                <span>Perfil</span>
            </a>
        </nav>

        <a href="create.php" class="fab">
            <span class="material-symbols-outlined">add</span>
        </a>
    </div>
</body>
</html>
