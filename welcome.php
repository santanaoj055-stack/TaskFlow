<?php
require_once __DIR__ . '/config/database.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TaskFlow - Gestión Inteligente de Tareas</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Symbols+Outlined" rel="stylesheet">
    <link rel="icon" type="image/svg+xml" href="assets/logo.svg">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            color: #1b1b24;
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
        }
        .container {
            max-width: 1100px;
            margin: 0 auto;
            padding: 0 24px;
        }

        /* Nav */
        .nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 0;
        }
        .nav .logo {
            font-size: 22px;
            font-weight: 800;
            color: #4f46e5;
            text-decoration: none;
        }
        .nav-links {
            display: flex;
            gap: 12px;
        }
        .nav-links a {
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            padding: 10px 20px;
            border-radius: 8px;
            transition: all 0.2s;
        }
        .nav-links .btn-outline {
            color: #4f46e5;
            border: 2px solid #4f46e5;
        }
        .nav-links .btn-outline:hover {
            background: #eef2ff;
        }
        .nav-links .btn-primary {
            color: #fff;
            background: #4f46e5;
        }
        .nav-links .btn-primary:hover {
            background: #4338ca;
        }

        /* Hero */
        .hero {
            padding: 80px 0 60px;
            text-align: center;
        }
        .hero h1 {
            font-size: 48px;
            font-weight: 800;
            line-height: 1.1;
            margin-bottom: 16px;
            letter-spacing: -0.03em;
        }
        .hero h1 span {
            color: #4f46e5;
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .hero p {
            font-size: 18px;
            color: #777587;
            max-width: 600px;
            margin: 0 auto 32px;
        }
        .hero-buttons {
            display: flex;
            gap: 12px;
            justify-content: center;
            flex-wrap: wrap;
        }
        .hero-buttons a {
            text-decoration: none;
            font-size: 16px;
            font-weight: 600;
            padding: 14px 32px;
            border-radius: 10px;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .hero-buttons .btn-primary {
            color: #fff;
            background: #4f46e5;
            box-shadow: 0 4px 16px rgba(79, 70, 229, 0.35);
        }
        .hero-buttons .btn-primary:hover {
            background: #4338ca;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(79, 70, 229, 0.45);
        }
        .hero-buttons .btn-secondary {
            color: #4f46e5;
            border: 2px solid #4f46e5;
        }
        .hero-buttons .btn-secondary:hover {
            background: #eef2ff;
            transform: translateY(-2px);
        }

        /* Hero Image */
        .hero-image {
            margin-top: 48px;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(79, 70, 229, 0.15);
        }
        .hero-image img {
            width: 100%;
            display: block;
        }

        /* Features */
        .features {
            padding: 80px 0;
        }
        .features h2 {
            text-align: center;
            font-size: 36px;
            font-weight: 700;
            margin-bottom: 48px;
        }
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 24px;
        }
        .feature-card {
            background: #fcf8ff;
            padding: 32px;
            border-radius: 16px;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .feature-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 32px rgba(79, 70, 229, 0.08);
        }
        .feature-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            background: #eef2ff;
            color: #4f46e5;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 16px;
        }
        .feature-icon .material-symbols-outlined {
            font-size: 28px;
        }
        .feature-card h3 {
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 8px;
        }
        .feature-card p {
            font-size: 14px;
            color: #777587;
        }

        /* Showcase */
        .showcase {
            padding: 80px 0;
        }
        .showcase h2 {
            text-align: center;
            font-size: 36px;
            font-weight: 700;
            margin-bottom: 16px;
        }
        .showcase > .container > p {
            text-align: center;
            color: #777587;
            font-size: 18px;
            max-width: 600px;
            margin: 0 auto 48px;
        }
        .showcase-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 24px;
        }
        .showcase-item {
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 16px rgba(0,0,0,0.08);
            transition: transform 0.2s;
        }
        .showcase-item:hover {
            transform: translateY(-4px);
        }
        .showcase-item img {
            width: 100%;
            display: block;
        }
        .showcase-item .caption {
            padding: 16px 20px;
            font-size: 14px;
            font-weight: 600;
            color: #464555;
            background: #fff;
        }

        /* CTA */
        .cta {
            padding: 80px 0;
            text-align: center;
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            color: #fff;
        }
        .cta h2 {
            font-size: 36px;
            font-weight: 700;
            margin-bottom: 16px;
        }
        .cta p {
            font-size: 18px;
            opacity: 0.9;
            margin-bottom: 32px;
        }
        .cta a {
            text-decoration: none;
            font-size: 16px;
            font-weight: 600;
            padding: 14px 32px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #fff;
            color: #4f46e5;
            transition: transform 0.2s;
        }
        .cta a:hover {
            transform: translateY(-2px);
        }

        /* Footer */
        .footer {
            padding: 32px 0;
            text-align: center;
            font-size: 14px;
            color: #777587;
            background: #fcf8ff;
        }

        @media (max-width: 768px) {
            .hero h1 { font-size: 32px; }
            .features h2, .showcase h2, .cta h2 { font-size: 28px; }
            .nav .logo { font-size: 18px; }
        }
    </style>
</head>
<body>
    <div class="container">
        <nav class="nav">
            <a href="welcome.php" class="logo">
                <img src="assets/logo.svg" alt="TaskFlow" style="width:28px;height:28px;vertical-align:middle;margin-right:6px">
                TaskFlow
            </a>
            <?php if (usuario_autenticado()): ?>
                <div style="display:flex;align-items:center;gap:12px">
                    <span style="font-size:14px;color:var(--text-secondary, #777587)">
                        <span class="material-symbols-outlined" style="font-size:18px;vertical-align:middle">account_circle</span>
                        <?= htmlspecialchars(usuario_nombre()) ?>
                    </span>
                    <a href="index.php" class="btn-primary" style="font-size:14px;padding:10px 20px">Ir a mis tareas</a>
                    <a href="logout.php" style="font-size:14px;color:#777587;text-decoration:none">Salir</a>
                </div>
            <?php else: ?>
                <div class="nav-links">
                    <a href="login.php" class="btn-outline">Iniciar Sesión</a>
                    <a href="register.php" class="btn-primary">Crear Cuenta</a>
                </div>
            <?php endif; ?>
        </nav>
    </div>

    <section class="hero">
        <div class="container">
            <h1>Organiza tu vida con <span>TaskFlow</span></h1>
            <p>La forma más inteligente de gestionar tus tareas, priorizar tu trabajo y alcanzar tus metas día a día.</p>
            <div class="hero-buttons">
                <?php if (usuario_autenticado()): ?>
                    <a href="index.php" class="btn-primary"><span class="material-symbols-outlined">checklist</span> Ir a mis tareas</a>
                <?php else: ?>
                    <a href="register.php" class="btn-primary"><span class="material-symbols-outlined">person_add</span> Empezar gratis</a>
                    <a href="login.php" class="btn-secondary"><span class="material-symbols-outlined">login</span> Iniciar Sesión</a>
                <?php endif; ?>
            </div>
            <div class="hero-image">
                <img src="https://images.unsplash.com/photo-1611224923853-80b023f02d71?w=1100&h=600&fit=crop" alt="TaskFlow Dashboard" loading="lazy">
            </div>
        </div>
    </section>

    <section class="features">
        <div class="container">
            <h2>Todo lo que necesitas</h2>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon"><span class="material-symbols-outlined">checklist</span></div>
                    <h3>Gestión de Tareas</h3>
                    <p>Crea, edita y organiza tus tareas con prioridades y fechas de vencimiento. Mantén el control de todo lo que tienes que hacer.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon"><span class="material-symbols-outlined">calendar_today</span></div>
                    <h3>Calendario Integrado</h3>
                    <p>Visualiza tus tareas en un calendario mensual. Nunca pierdas de vista una fecha importante.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon"><span class="material-symbols-outlined">timer</span></div>
                    <h3>Modo Enfoque</h3>
                    <p>Concéntrate con el temporizador Pomodoro integrado. Trabaja en intervalos de 25 minutos con descansos programados.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon"><span class="material-symbols-outlined">search</span></div>
                    <h3>Búsqueda Rápida</h3>
                    <p>Encuentra cualquier tarea al instante con nuestro buscador integrado. Filtra por título o descripción.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon"><span class="material-symbols-outlined">bar_chart</span></div>
                    <h3>Estadísticas</h3>
                    <p>Dale seguimiento a tu progreso con estadísticas detalladas: tareas completadas, pendientes, vencidas y más.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon"><span class="material-symbols-outlined">priority</span></div>
                    <h3>Prioridades</h3>
                    <p>Asigna prioridades alta, media o baja a tus tareas. Organiza tu día según lo que realmente importa.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="showcase">
        <div class="container">
            <h2>Capturas de la aplicación</h2>
            <p>Una interfaz limpia y moderna diseñada para que puedas concentrarte en lo importante.</p>
            <div class="showcase-grid">
                <div class="showcase-item">
                    <img src="https://images.unsplash.com/photo-1484480974693-6ca0a78fb36b?w=600&h=400&fit=crop" alt="Lista de tareas" loading="lazy">
                    <div class="caption">Lista de tareas con filtros</div>
                </div>
                <div class="showcase-item">
                    <img src="https://images.unsplash.com/photo-1506784983877-45594efa4cbe?w=600&h=400&fit=crop" alt="Calendario de tareas" loading="lazy">
                    <div class="caption">Calendario mensual</div>
                </div>
                <div class="showcase-item">
                    <img src="https://images.unsplash.com/photo-1499750310107-5fef28a66643?w=600&h=400&fit=crop" alt="Enfoque y productividad" loading="lazy">
                    <div class="caption">Modo enfoque Pomodoro</div>
                </div>
            </div>
        </div>
    </section>

    <section class="cta">
        <div class="container">
            <h2>¿Listo para ser más productivo?</h2>
            <p>Únete a TaskFlow y empieza a organizar tus tareas de forma inteligente.</p>
            <?php if (usuario_autenticado()): ?>
                <a href="index.php"><span class="material-symbols-outlined">checklist</span> Ir a mis tareas</a>
            <?php else: ?>
                <a href="register.php"><span class="material-symbols-outlined">person_add</span> Crear cuenta gratis</a>
            <?php endif; ?>
        </div>
    </section>

    <footer class="footer">
        <div class="container">
            &copy; 2026 TaskFlow. Hecho con dedicaci&oacute;n.
        </div>
    </footer>
</body>
</html>
