# TaskFlow

Gestor de tareas simple e intuitivo construido con PHP nativo y MySQL.

## Tecnologías

- **Backend:** PHP 8+ (sin frameworks)
- **Base de datos:** MySQL / MariaDB
- **Frontend:** CSS vanilla, Google Fonts (Inter), Material Symbols

## Requisitos

- PHP 8.0 o superior
- MySQL / MariaDB
- Servidor web (Apache, Nginx, o `php -S`)

## Instalación

1. Clonar el repositorio:
   ```bash
   git clone https://github.com/santanaoj055-stack/TaskFlow.git
   cd TaskFlow
   ```

2. Importar la base de datos:
   ```bash
   mysql -u root -p < schema.sql
   ```

3. Configurar credenciales en `config/database.php`:
   ```php
   $host = getenv('DB_HOST') ?: 'localhost';
   $dbname = getenv('DB_NAME') ?: 'tareas_app';
   $username = getenv('DB_USER') ?: 'root';
   $password = getenv('DB_PASS') ?: 'tu_password';
   ```
   O usar variables de entorno: `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`.

4. Iniciar el servidor:
   ```bash
   php -S localhost:8000
   ```

5. Abrir en el navegador: [http://localhost:8000](http://localhost:8000)

## Páginas

| Ruta | Descripción |
|------|-------------|
| `/welcome.php` | Landing page |
| `/register.php` | Registro de usuario |
| `/login.php` | Inicio de sesión |
| `/index.php` | Panel principal con tareas |
| `/create.php` | Crear nueva tarea |
| `/edit.php?id=N` | Editar tarea existente |
| `/search.php` | Buscar tareas |
| `/calendar.php` | Vista calendario |
| `/focus.php` | Modo enfoque con temporizador |
| `/profile.php` | Perfil del usuario |
| `/settings.php` | Ajustes |
