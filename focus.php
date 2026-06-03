<?php
require_once __DIR__ . '/config/database.php';
require_login();

$stmt = $pdo->prepare('SELECT * FROM tareas WHERE usuario_id = :usuario_id AND completada = 0 ORDER BY FIELD(prioridad, "alta", "media", "baja"), fecha_vencimiento ASC, creada_en DESC LIMIT 1');
$stmt->execute([':usuario_id' => usuario_id()]);
$siguiente = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TaskFlow - Enfoque</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Symbols+Outlined" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .focus-container {
            text-align: center;
            padding: 40px 0;
        }
        .focus-timer {
            position: relative;
            width: 220px;
            height: 220px;
            margin: 0 auto 32px;
        }
        .focus-timer svg {
            transform: rotate(-90deg);
        }
        .focus-timer circle {
            fill: none;
            stroke-width: 6;
        }
        .focus-timer .bg {
            stroke: var(--surface-dim);
        }
        .focus-timer .progress {
            stroke: var(--primary);
            stroke-linecap: round;
            transition: stroke-dashoffset 1s linear;
        }
        .focus-time {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-size: 44px;
            font-weight: 700;
            color: var(--text-primary);
        }
        .focus-label {
            font-size: 13px;
            color: var(--text-tertiary);
            margin-top: 4px;
        }
        .focus-controls {
            display: flex;
            justify-content: center;
            gap: 16px;
            margin-bottom: 32px;
        }
        .focus-btn {
            width: 56px;
            height: 56px;
            border-radius: 50%;
            border: none;
            background: var(--primary);
            color: #fff;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s;
            box-shadow: var(--shadow-md);
        }
        .focus-btn:hover {
            background: var(--primary-hover);
            transform: scale(1.05);
        }
        .focus-btn.secondary {
            background: var(--surface-dim);
            color: var(--text-secondary);
        }
        .focus-btn.secondary:hover {
            background: var(--border);
        }
        .focus-btn .material-symbols-outlined {
            font-size: 28px;
        }
        .focus-task-card {
            background: var(--surface-card);
            padding: 20px;
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-sm);
            text-align: left;
        }
        .focus-task-card h3 {
            font-size: 13px;
            font-weight: 600;
            color: var(--text-tertiary);
            margin-bottom: 4px;
        }
        .focus-task-card p {
            font-size: 18px;
            font-weight: 600;
            color: var(--text-primary);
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
            <h1 class="form-title">Enfoque</h1>
        </header>

        <main class="main-content">
            <div class="focus-container">
                <div class="focus-timer">
                    <svg viewBox="0 0 220 220">
                        <circle class="bg" cx="110" cy="110" r="98"/>
                        <circle class="progress" id="timer-progress" cx="110" cy="110" r="98"
                            stroke-dasharray="615.75" stroke-dashoffset="0"/>
                    </svg>
                    <div class="focus-time" id="focus-time">25:00</div>
                    <div class="focus-label">Tiempo restante</div>
                </div>

                <div class="focus-controls">
                    <button class="focus-btn secondary" onclick="resetTimer()" aria-label="Reiniciar">
                        <span class="material-symbols-outlined">restart_alt</span>
                    </button>
                    <button class="focus-btn" id="toggle-btn" onclick="toggleTimer()" aria-label="Iniciar">
                        <span class="material-symbols-outlined" id="toggle-icon">play_arrow</span>
                    </button>
                    <button class="focus-btn secondary" onclick="skipBreak()" aria-label="Saltar">
                        <span class="material-symbols-outlined">skip_next</span>
                    </button>
                </div>

                <?php if ($siguiente): ?>
                    <div class="focus-task-card">
                        <h3>SIGUIENTE TAREA</h3>
                        <p><?= htmlspecialchars($siguiente['titulo']) ?></p>
                        <div class="task-meta" style="margin-top:8px">
                            <span class="priority-badge <?= $siguiente['prioridad'] ?>"><?= $siguiente['prioridad'] ?></span>
                            <?php if ($siguiente['fecha_vencimiento']): ?>
                                <span class="meta-item">
                                    <span class="material-symbols-outlined meta-icon">calendar_today</span>
                                    <?= htmlspecialchars($siguiente['fecha_vencimiento']) ?>
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="focus-task-card" style="text-align:center">
                        <span class="material-symbols-outlined" style="font-size:36px;color:var(--success);margin-bottom:8px">check_circle</span>
                        <h3>¡Todo completado!</h3>
                        <p style="font-size:14px;font-weight:400;color:var(--text-tertiary)">No tienes tareas pendientes</p>
                    </div>
                <?php endif; ?>
            </div>
        </main>
    </div>

    <script>
        let timer = null;
        let running = false;
        let seconds = 25 * 60;
        let isBreak = false;
        const circumference = 615.75;

        function updateDisplay() {
            const m = String(Math.floor(seconds / 60)).padStart(2, '0');
            const s = String(seconds % 60).padStart(2, '0');
            document.getElementById('focus-time').textContent = m + ':' + s;
            const offset = circumference - (seconds / (25 * 60)) * circumference;
            document.getElementById('timer-progress').style.strokeDashoffset = offset;
        }

        function toggleTimer() {
            const btn = document.getElementById('toggle-btn');
            const icon = document.getElementById('toggle-icon');
            if (running) {
                clearInterval(timer);
                running = false;
                icon.textContent = 'play_arrow';
            } else {
                timer = setInterval(() => {
                    seconds--;
                    updateDisplay();
                    if (seconds <= 0) {
                        clearInterval(timer);
                        running = false;
                        icon.textContent = 'play_arrow';
                        if (isBreak) {
                            isBreak = false;
                            seconds = 25 * 60;
                            document.querySelector('.focus-label').textContent = 'Tiempo restante';
                        } else {
                            isBreak = true;
                            seconds = 5 * 60;
                            document.querySelector('.focus-label').textContent = 'Descanso';
                        }
                        updateDisplay();
                        alert(isBreak ? '¡Tiempo de descanso!' : '¡Sesión completada!');
                    }
                }, 1000);
                running = true;
                icon.textContent = 'pause';
            }
        }

        function resetTimer() {
            clearInterval(timer);
            running = false;
            isBreak = false;
            seconds = 25 * 60;
            document.querySelector('.focus-label').textContent = 'Tiempo restante';
            document.getElementById('toggle-icon').textContent = 'play_arrow';
            updateDisplay();
        }

        function skipBreak() {
            clearInterval(timer);
            running = false;
            seconds = 25 * 60;
            isBreak = false;
            document.querySelector('.focus-label').textContent = 'Tiempo restante';
            document.getElementById('toggle-icon').textContent = 'play_arrow';
            updateDisplay();
        }
    </script>
</body>
</html>
