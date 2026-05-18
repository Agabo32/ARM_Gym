# ARM Gym — Sistema de gestión administrativa

Plataforma web profesional para gimnasios: clientes, mensualidades, pagos, ingresos, roles y **bitácora de actividad**.

## Tecnologías

| Capa | Stack |
|------|--------|
| Frontend | HTML5, CSS3, TailwindCSS, JavaScript, AJAX, Chart.js |
| Backend | PHP 8+, arquitectura MVC, API REST |
| Base de datos | MySQL (PDO) |
| Seguridad | Sesiones, CSRF, `password_hash()`, control por roles |

## Instalación (XAMPP)

1. Copia el proyecto en `C:\xampp\htdocs\ARM_Gym`
2. Inicia **Apache** y **MySQL**
3. Importa la base de datos en phpMyAdmin:
   - Archivo: `database.sql`
4. Ejecuta el instalador de contraseñas:
   - `http://localhost/ARM_Gym/install.php`
5. **Elimina `install.php`** después de usarlo
6. Accede al sistema: `http://localhost/ARM_Gym/login`

### Credenciales por defecto

| Rol | Email | Contraseña |
|-----|-------|------------|
| Administrador | admin@gym.com | Admin123! |
| Trabajador | trabajadora@gym.com | Admin123! |

## Estructura del proyecto

```
ARM_Gym/
├── app/
│   ├── Controllers/    # Lógica MVC
│   ├── Models/         # Acceso a datos
│   ├── Middleware/     # Auth y Admin
│   ├── Core/           # Router, Database, Session
│   └── Services/       # BitacoraService
├── views/              # Vistas PHP + Tailwind
├── routes/             # web.php y api.php
├── assets/             # CSS y JS
├── config/             # config.php
├── uploads/            # Fotos y comprobantes
├── database.sql
└── index.php           # Front controller
```

## Roles

### Administrador
- Dashboard financiero completo con gráficos
- Gestión de usuarios y trabajadores
- Bitácora y exportación de reportes
- Configuración del gimnasio

### Trabajador
- Registrar y editar clientes
- Registrar pagos y consultar mensualidades
- Sin acceso al dashboard financiero administrativo ni bitácora

## Bitácora

Todas las acciones importantes se registran en la tabla `bitacora`:
- Login / logout
- CRUD de clientes, pagos y usuarios
- Cambios de configuración
- Exportaciones

Ruta: **Bitácora** (solo administrador) → `/bitacora`

## API REST

Endpoints (requieren sesión activa):

| Método | Ruta | Descripción |
|--------|------|-------------|
| GET | `/api/clientes` | Listar clientes |
| GET | `/api/clientes/buscar?q=` | Búsqueda |
| GET | `/api/cliente?id=` | Cliente + pagos |
| GET | `/api/dashboard` | Estadísticas (admin) |
| GET | `/api/bitacora` | Registros (admin) |

## Configuración de base de datos

Edita `config/config.php` si tus credenciales difieren:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'arm_gym');
define('DB_USER', 'root');
define('DB_PASS', '');
```

## Licencia

Proyecto educativo / uso interno del gimnasio.
