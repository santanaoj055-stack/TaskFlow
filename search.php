<?php
require_once __DIR__ . '/config/database.php';
require_login();

$query = trim($_GET['q'] ?? '');
$resultados = [];

if ($query !== '') {
    $stmt = $pdo->prepare(
        'SELECT * FROM tareas WHERE usuario_id = :usuario_id AND (titulo LIKE :q OR descripcion LIKE :q2) ORDER BY completada ASC, FIELD(prioridad, "alta", "media", "baja"), fecha_vencimiento ASC, creada_en DESC'
    );
    $like = "%$query%";
    $stmt->execute([':usuario_id' => usuario_id(), ':q' => $like, ':q2' => $like]);
    $resultados = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TaskFlow - Buscar</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Symbols+Outlined" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .search-box {
            display: flex;
            align-items: center;
            gap: 8px;
            background: var(--surface-card);
            padding: 4px 16px;
            border-radius: var(--radius-md);
            box-shadow: var(--shadow-sm);
            margin-bottom: 20px;
        }
        .search-box input {
            flex: 1;
            border: none;
            background: transparent;
            padding: 14px 0;
            font-size: 16px;
            font-family: inherit;
            color: var(--text-primary);
            outline: none;
        }
        .search-box input::placeholder {
            color: var(--text-tertiary);
        }
        .search-count {
            font-size: 13px;
            color: var(--text-tertiary);
            margin-bottom: 16px;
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
            <h1 class="form-title">Buscar</h1>
        </header>

        <main class="main-content">
            <form method="GET" action="search.php">
                <div class="search-box">
                    <span class="material-symbols-outlined" style="color:var(--text-tertiary)">search</span>
                    <input type="text" name="q" placeholder="Buscar tareas..." value="<?= htmlspecialchars($query) ?>" autofocus>
                    <?php if ($query !== ''): ?>
                        <a href="search.php" class="icon-btn-sm" aria-label="Limpiar">
                            <span class="material-symbols-outlined">close</span>
                        </a>
                    <?php endif; ?>
                </div>
            </form>

            <?php if ($query !== ''): ?>
                <p class="search-count"><?= count($resultados) ?> resultado<?= count($resultados) !== 1 ? 's' : '' ?> para "<?= htmlspecialchars($query) ?>"</p>

                <?php if (empty($resultados)): ?>
                    <div class="empty-state">
                        <span class="material-symbols-outlined empty-icon">search_off</span>
                        <h3>Sin resultados</h3>
                        <p>No encontramos tareas que coincidan con tu búsqueda.</p>
                    </div>
                <?php else: ?>
                    <div class="task-list">
                        <?php foreach ($resultados as $tarea): ?>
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
                <?php endif; ?>
            <?php endif; ?>
        </main>
    </div>
</body>
</html>
