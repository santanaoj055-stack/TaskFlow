<?php
require_once __DIR__ . '/config/database.php';
require_login();

$mes = (int) ($_GET['mes'] ?? date('n'));
$anio = (int) ($_GET['anio'] ?? date('Y'));

if ($mes < 1) { $mes = 12; $anio--; }
if ($mes > 12) { $mes = 1; $anio++; }

$primer_dia = mktime(0, 0, 0, $mes, 1, $anio);
$dias_en_mes = date('t', $primer_dia);
$dia_semana_inicio = (int) date('w', $primer_dia);
$nombre_mes = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'][$mes - 1];

$stmt = $pdo->prepare(
    'SELECT DAY(fecha_vencimiento) as dia, COUNT(*) as total FROM tareas WHERE usuario_id = :usuario_id AND YEAR(fecha_vencimiento) = :anio AND MONTH(fecha_vencimiento) = :mes GROUP BY dia'
);
$stmt->execute([':usuario_id' => usuario_id(), ':anio' => $anio, ':mes' => $mes]);
$tareas_por_dia = [];
foreach ($stmt->fetchAll() as $row) {
    $tareas_por_dia[(int)$row['dia']] = (int)$row['total'];
}

$stmt2 = $pdo->prepare(
    'SELECT * FROM tareas WHERE usuario_id = :usuario_id AND fecha_vencimiento IS NOT NULL AND YEAR(fecha_vencimiento) = :anio AND MONTH(fecha_vencimiento) = :mes ORDER BY fecha_vencimiento ASC, FIELD(prioridad, "alta", "media", "baja")'
);
$stmt2->execute([':usuario_id' => usuario_id(), ':anio' => $anio, ':mes' => $mes]);
$tareas_mes = $stmt2->fetchAll();

$hoy = date('Y-m-d');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TaskFlow - Calendario</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Symbols+Outlined" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .calendar-nav {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
        }
        .calendar-nav h2 {
            font-size: 18px;
            font-weight: 700;
        }
        .calendar-nav a {
            color: var(--text-secondary);
            text-decoration: none;
            padding: 8px;
            border-radius: var(--radius-full);
            transition: background 0.2s;
        }
        .calendar-nav a:hover {
            background: var(--surface-dim);
        }
        .calendar-grid {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 4px;
            margin-bottom: 24px;
        }
        .calendar-header {
            text-align: center;
            font-size: 11px;
            font-weight: 600;
            color: var(--text-tertiary);
            padding: 8px 0;
        }
        .calendar-day {
            aspect-ratio: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            border-radius: var(--radius-sm);
            font-size: 14px;
            font-weight: 500;
            color: var(--text-primary);
            background: var(--surface-card);
            position: relative;
            cursor: pointer;
            text-decoration: none;
            transition: background 0.2s;
        }
        .calendar-day:hover {
            background: var(--primary-light);
        }
        .calendar-day.empty {
            background: transparent;
            cursor: default;
        }
        .calendar-day.today {
            background: var(--primary);
            color: #fff;
            font-weight: 700;
        }
        .calendar-day.today:hover {
            background: var(--primary-hover);
        }
        .calendar-day.other-month {
            color: var(--text-tertiary);
            opacity: 0.4;
        }
        .calendar-dot {
            width: 5px;
            height: 5px;
            border-radius: 50%;
            background: var(--primary);
            margin-top: 2px;
        }
        .calendar-day.today .calendar-dot {
            background: #fff;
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
            <h1 class="form-title">Calendario</h1>
        </header>

        <main class="main-content">
            <div class="calendar-nav">
                <a href="?mes=<?= $mes - 1 ?>&anio=<?= $anio ?>">
                    <span class="material-symbols-outlined">chevron_left</span>
                </a>
                <h2><?= $nombre_mes ?> <?= $anio ?></h2>
                <a href="?mes=<?= $mes + 1 ?>&anio=<?= $anio ?>">
                    <span class="material-symbols-outlined">chevron_right</span>
                </a>
            </div>

            <div class="calendar-grid">
                <div class="calendar-header">Dom</div>
                <div class="calendar-header">Lun</div>
                <div class="calendar-header">Mar</div>
                <div class="calendar-header">Mié</div>
                <div class="calendar-header">Jue</div>
                <div class="calendar-header">Vie</div>
                <div class="calendar-header">Sáb</div>

                <?php for ($i = 0; $i < $dia_semana_inicio; $i++): ?>
                    <div class="calendar-day empty"></div>
                <?php endfor; ?>

                <?php for ($d = 1; $d <= $dias_en_mes; $d++): ?>
                    <?php
                    $fecha = sprintf('%04d-%02d-%02d', $anio, $mes, $d);
                    $es_hoy = $fecha === $hoy;
                    $tiene_tareas = isset($tareas_por_dia[$d]);
                    ?>
                    <a href="#dia-<?= $d ?>" class="calendar-day <?= $es_hoy ? 'today' : '' ?>">
                        <?= $d ?>
                        <?php if ($tiene_tareas): ?>
                            <span class="calendar-dot"></span>
                        <?php endif; ?>
                    </a>
                <?php endfor; ?>
            </div>

            <?php if (empty($tareas_mes)): ?>
                <div class="empty-state">
                    <span class="material-symbols-outlined empty-icon">calendar_month</span>
                    <h3>Sin tareas este mes</h3>
                    <p>No hay tareas con fecha de vencimiento en <?= $nombre_mes ?>.</p>
                    <a href="create.php" class="btn btn-primary">+ Nueva Tarea</a>
                </div>
            <?php else: ?>
                <p style="font-size:13px;color:var(--text-tertiary);margin-bottom:12px">
                    <?= count($tareas_mes) ?> tarea<?= count($tareas_mes) !== 1 ? 's' : '' ?> con vencimiento en <?= $nombre_mes ?>
                </p>
                <div class="task-list">
                    <?php foreach ($tareas_mes as $tarea): ?>
                        <div class="task-card <?= $tarea['completada'] ? 'completed' : '' ?>" id="dia-<?= date('j', strtotime($tarea['fecha_vencimiento'])) ?>">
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
                                    <span class="meta-item">
                                        <span class="material-symbols-outlined meta-icon">calendar_today</span>
                                        <?= htmlspecialchars($tarea['fecha_vencimiento']) ?>
                                    </span>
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
        </main>
    </div>
</body>
</html>
