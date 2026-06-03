<?php
require_once __DIR__ . '/config/database.php';
require_login();

$id = (int) ($_GET['id'] ?? 0);

$stmt = $pdo->prepare('SELECT * FROM tareas WHERE id = :id AND usuario_id = :usuario_id');
$stmt->execute([':id' => $id, ':usuario_id' => usuario_id()]);
$tarea = $stmt->fetch();

if (!$tarea) {
    header('Location: index.php');
    exit;
}

$error = '';
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = trim($_POST['titulo'] ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');
    $prioridad = $_POST['prioridad'] ?? 'media';
    $fecha_vencimiento = trim($_POST['fecha_vencimiento'] ?? '');

    if ($titulo === '') {
        $error = 'El título es obligatorio.';
    } elseif (!in_array($prioridad, ['baja', 'media', 'alta'])) {
        $error = 'Prioridad inválida.';
    } else {
        $stmt = $pdo->prepare(
            'UPDATE tareas SET titulo = :titulo, descripcion = :descripcion, prioridad = :prioridad, fecha_vencimiento = :fecha_vencimiento WHERE id = :id AND usuario_id = :usuario_id'
        );
        $stmt->execute([
            ':titulo' => $titulo,
            ':descripcion' => $descripcion ?: null,
            ':prioridad' => $prioridad,
            ':fecha_vencimiento' => $fecha_vencimiento ?: null,
            ':id' => $id,
            ':usuario_id' => usuario_id(),
        ]);
        $success = true;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TaskFlow - Editar Tarea</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Symbols+Outlined" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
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
            <h1 class="form-title">Editar Tarea</h1>
        </header>

        <main class="main-content">
            <div class="form-section-label">
                <span class="material-symbols-outlined">fluorescent</span>
                FLUJO DE TRABAJO
            </div>
            <p class="form-subtitle">Actualiza los detalles de tu tarea</p>

            <?php if ($error): ?>
                <div class="alert error">
                    <span class="material-symbols-outlined alert-icon">error</span>
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="alert success">
                    <span class="material-symbols-outlined alert-icon">check_circle</span>
                    Tarea actualizada correctamente
                </div>
                <script>setTimeout(() => window.location.href = 'index.php', 1500);</script>
            <?php endif; ?>

            <form method="POST" class="task-form" <?= $success ? 'style="display:none"' : '' ?>>
                <div class="form-group">
                    <label for="titulo">Título *</label>
                    <input type="text" name="titulo" id="titulo" required maxlength="255"
                           placeholder="Ej: Comprar víveres"
                           value="<?= htmlspecialchars($tarea['titulo']) ?>">
                </div>

                <div class="form-group">
                    <label for="descripcion">Descripción</label>
                    <textarea name="descripcion" id="descripcion" rows="3"
                              placeholder="Añade detalles..."><?= htmlspecialchars($tarea['descripcion']) ?></textarea>
                </div>

                <div class="form-group">
                    <label for="fecha_vencimiento">Fecha de vencimiento</label>
                    <div class="input-with-icon">
                        <span class="material-symbols-outlined input-icon">calendar_today</span>
                        <input type="date" name="fecha_vencimiento" id="fecha_vencimiento"
                               value="<?= htmlspecialchars($tarea['fecha_vencimiento'] ?? '') ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label>Prioridad</label>
                    <div class="priority-selector">
                        <label class="priority-option <?= $tarea['prioridad'] === 'baja' ? 'selected' : '' ?>">
                            <input type="radio" name="prioridad" value="baja" <?= $tarea['prioridad'] === 'baja' ? 'checked' : '' ?>>
                            <span class="priority-label baja">Baja</span>
                        </label>
                        <label class="priority-option <?= $tarea['prioridad'] === 'media' ? 'selected' : '' ?>">
                            <input type="radio" name="prioridad" value="media" <?= $tarea['prioridad'] === 'media' ? 'checked' : '' ?>>
                            <span class="priority-label media">Media</span>
                        </label>
                        <label class="priority-option <?= $tarea['prioridad'] === 'alta' ? 'selected' : '' ?>">
                            <input type="radio" name="prioridad" value="alta" <?= $tarea['prioridad'] === 'alta' ? 'checked' : '' ?>>
                            <span class="priority-label alta">Alta</span>
                        </label>
                    </div>
                </div>

                <div class="form-actions">
                    <a href="index.php" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary">
                        <span class="material-symbols-outlined btn-icon">save</span>
                        Actualizar Tarea
                    </button>
                </div>
            </form>
        </main>
    </div>
</body>
</html>
