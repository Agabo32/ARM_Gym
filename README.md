<div align="center">

<img src="https://capsule-render.vercel.app/api?type=waving&color=0,0a0b0f,1a1f2e,f5c518&height=210&section=header&text=ARM%20Gym&fontSize=60&fontColor=f5c518&animation=twinkling&fontAlignY=38&desc=Sistema%20de%20Gestión%20Administrativa%20para%20Gimnasios&descAlignY=56&descSize=17&descColor=ffffff" width="100%"/>

<br/>

<img src="https://readme-typing-svg.demolab.com?font=Fira+Code&weight=600&size=20&duration=2800&pause=900&color=F5C518&center=true&vCenter=true&width=700&lines=🏋️+Gestión+de+Clientes+%26+Mensualidades;💳+Control+de+Pagos+e+Ingresos;📊+Dashboard+Financiero+con+Gráficos;🔐+Autenticación+segura+con+roles;📋+Bitácora+completa+de+actividad;🚀+PHP+8+%7C+MVC+%7C+MySQL+%7C+TailwindCSS" alt="Typing SVG"/>

<br/>

[![Deploy](https://img.shields.io/badge/🌐_Demo_en_Vivo-arm--gym.vercel.app-f5c518?style=for-the-badge)](https://arm-gym.vercel.app)
[![Repo](https://img.shields.io/badge/📁_Repositorio-GitHub-181717?style=for-the-badge&logo=github)](https://github.com/Agabo32/ARM_Gym)

<br/>

![PHP](https://img.shields.io/badge/PHP_8+-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![TailwindCSS](https://img.shields.io/badge/TailwindCSS-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black)
![Chart.js](https://img.shields.io/badge/Chart.js-FF6384?style=for-the-badge&logo=chartdotjs&logoColor=white)

<br/>

![PHP](https://img.shields.io/github/languages/top/Agabo32/ARM_Gym?style=flat-square&color=777BB4)
![Last commit](https://img.shields.io/github/last-commit/Agabo32/ARM_Gym?style=flat-square&color=f5c518)
![License](https://img.shields.io/badge/licencia-educativo-27AE60?style=flat-square)
![Status](https://img.shields.io/badge/estado-en_producción-27AE60?style=flat-square)

</div>

---

## 📋 Descripción

**ARM Gym** es una plataforma web administrativa **fullstack** desarrollada para centralizar y automatizar la operación de un gimnasio. Permite gestionar clientes, controlar mensualidades, registrar pagos, visualizar ingresos y auditar toda la actividad del sistema desde un solo lugar.

El sistema cuenta con una interfaz moderna de **tema oscuro estilo SaaS**, diseñada con TailwindCSS y gráficos dinámicos con Chart.js.

```
🏗️  Arquitectura:  MVC (Modelo - Vista - Controlador)
🔒  Seguridad:     Sesiones + CSRF + PDO + password_hash()
👥  Roles:         Administrador / Trabajador
📋  Bitácora:      Registro automático de toda la actividad
🌐  Demo:          https://arm-gym.vercel.app
```

---

## 🚀 Funcionalidades Principales

<table>
<tr>
<td width="50%">

### 👑 Administrador
- 📊 Dashboard financiero con gráficos (Chart.js)
- 💰 Ingresos del día / semana / mes / año
- 👥 Gestión completa de clientes
- 💳 Registro y control de pagos
- 🧑‍💼 Gestión de usuarios y trabajadores
- 📋 Bitácora completa de actividad
- 📈 Reportes y exportaciones
- ⚙️ Configuración del gimnasio

</td>
<td width="50%">

### 👷 Trabajador
- ✅ Registrar y editar clientes
- ✅ Registrar pagos y mensualidades
- ✅ Consultar historial de pagos
- ✅ Ver estado de membresías
- ❌ Sin acceso al dashboard financiero
- ❌ Sin acceso a la bitácora
- ❌ Sin gestión de usuarios

</td>
</tr>
</table>

---

## 🏗️ Stack Tecnológico

<div align="center">

| Capa | Tecnología | Descripción |
|---|---|---|
| 🎨 **Frontend** | HTML5, CSS3, TailwindCSS | Interfaz dark mode, responsive, estilo SaaS |
| ⚡ **Interacción** | JavaScript + AJAX | Búsqueda en tiempo real, modales, sin recargas |
| 📊 **Gráficos** | Chart.js | Dashboard con barras, dona y gráficos de área |
| ⚙️ **Backend** | PHP 8+ | API REST + arquitectura MVC |
| 🗄️ **Base de datos** | MySQL + PDO | Relacional, normalizada, con índices optimizados |
| 🔐 **Seguridad** | Sesiones + CSRF | Control de acceso por roles, tokens de sesión |

</div>

---

## 🗄️ Estructura del Proyecto

```
📦 ARM_Gym/
├── 🧠 app/
│   ├── Controllers/        # Lógica de cada módulo (MVC)
│   ├── Models/             # Acceso y consultas a la BD
│   ├── Middleware/         # Auth y control de roles (Admin)
│   ├── Core/               # Router, Database, Session
│   └── Services/           # BitacoraService
├── 👁️  views/              # Vistas PHP + TailwindCSS
├── 🛤️  routes/
│   ├── web.php             # Rutas de vistas
│   └── api.php             # Endpoints REST
├── 🎨 assets/              # CSS compilado y scripts JS
├── ⚙️  config/
│   └── config.php          # Configuración global
├── 📁 uploads/             # Fotos de clientes y comprobantes
├── 🗄️  database.sql        # Schema completo de la BD
├── 🚀 index.php            # Front controller
├── 🔧 bootstrap.php        # Inicialización del sistema
└── 📦 install.php          # Instalador de credenciales iniciales
```

---

## ⚙️ Instalación con XAMPP

**1.** 📥 **Clonar el repositorio**
```bash
git clone https://github.com/Agabo32/ARM_Gym.git
```

**2.** 📂 **Copiar a htdocs**
```
C:\xampp\htdocs\ARM_Gym
```

**3.** ▶️ **Iniciar Apache y MySQL** desde el panel de XAMPP

**4.** 🗄️ **Importar la base de datos** en phpMyAdmin
```
Archivo: database.sql
Base de datos: arm_gym
```

**5.** 🔧 **Configurar credenciales** en `config/config.php`
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'arm_gym');
define('DB_USER', 'root');
define('DB_PASS', '');
```

**6.** 🔑 **Ejecutar el instalador** para crear contraseñas iniciales
```
http://localhost/ARM_Gym/install.php
```

> ⚠️ **Importante:** Elimina `install.php` del servidor después de usarlo.

**7.** 🌐 **Acceder al sistema**
```
http://localhost/ARM_Gym/login
```

---

## 🔑 Credenciales por Defecto

<div align="center">

| Rol | Email | Contraseña | Acceso |
|---|---|---|---|
| 👑 Administrador | `admin@gym.com` | `Admin123!` | Completo |
| 👷 Trabajador | `trabajadora@gym.com` | `Admin123!` | Limitado |

</div>

> 🔐 Las contraseñas están encriptadas con `password_hash()` (bcrypt, cost 12).

---

## 🌐 API REST

Todos los endpoints requieren **sesión activa** y validación **CSRF**.

<details>
<summary><b>📡 Ver endpoints disponibles</b></summary>

<br/>

| Método | Ruta | Descripción | Rol |
|---|---|---|---|
| `GET` | `/api/clientes` | Listar clientes con filtros y paginación | Ambos |
| `GET` | `/api/clientes/buscar?q=` | Búsqueda en tiempo real | Ambos |
| `GET` | `/api/cliente?id=` | Detalle de cliente + historial de pagos | Ambos |
| `POST` | `/api/clientes` | Crear nuevo cliente | Ambos |
| `PUT` | `/api/clientes/{id}` | Actualizar cliente | Ambos |
| `DELETE` | `/api/clientes/{id}` | Eliminar cliente | Admin |
| `GET` | `/api/dashboard` | Estadísticas e ingresos | Admin |
| `GET` | `/api/bitacora` | Registros de actividad | Admin |
| `GET` | `/api/pagos` | Listar pagos con filtros | Ambos |
| `POST` | `/api/pagos` | Registrar nuevo pago | Ambos |

</details>

---

## 📋 Bitácora de Actividad

El sistema registra automáticamente **toda acción importante** en la tabla `bitacora`:

```
✅ Login y logout de usuarios
✅ Creación, edición y eliminación de clientes
✅ Registro y eliminación de pagos
✅ Gestión de usuarios y trabajadores
✅ Cambios en configuración del gimnasio
✅ Exportaciones de reportes
✅ Intentos de acceso fallidos
```

Cada registro guarda: **usuario**, **acción**, **módulo**, **IP**, **datos anteriores**, **datos nuevos**, **fecha/hora** y **resultado** (éxito / error / advertencia).

> 🔒 La ruta `/bitacora` es de acceso exclusivo para **Administradores**.

---

## 🔐 Seguridad Implementada

<table>
<tr>
<td>

- 🛡️ **PDO** con prepared statements (anti SQL Injection)
- 🔑 **CSRF Tokens** en todos los formularios y peticiones POST
- 🔒 **password_hash()** con bcrypt (cost 12)
- 🚧 **Control de acceso por roles** en cada ruta y endpoint

</td>
<td>

- ⏱️ **Expiración de sesión** automática por inactividad
- 🧹 **Sanitización** de todos los inputs del usuario
- 🔄 **Regeneración de session ID** en cada login
- 📝 **Bitácora** de intentos de acceso fallidos

</td>
</tr>
</table>

---

## 🗃️ Base de Datos

<details>
<summary><b>📊 Ver estructura de tablas</b></summary>

<br/>

```
📦 arm_gym (MySQL)
│
├── 👥 usuarios           → Cuentas del sistema
├── 🎭 roles              → administrador / trabajador
├── 🏋️  clientes          → Miembros del gimnasio
├── 💳 pagos              → Registro de mensualidades
├── 📦 tipos_plan         → Planes disponibles (semanal, mensual...)
├── 💰 metodos_pago       → Efectivo, transferencia, pago móvil, tarjeta
├── 📋 bitacora           → Log completo de actividad del sistema
├── ⚙️  configuraciones   → Parámetros del gimnasio
└── 🔑 sesiones_activas   → Control de sesiones en curso
```

</details>

---

## 👨‍💻 Autor

<div align="center">

<img src="https://avatars.githubusercontent.com/Agabo32" width="90" style="border-radius:50%;" alt="Gabriel Torrealba"/>

### Gabriel Torrealba

**Desarrollador Web Semi Junior**
*Ingeniería de Sistemas*

[![GitHub](https://img.shields.io/badge/GitHub-Agabo32-181717?style=for-the-badge&logo=github&logoColor=white)](https://github.com/Agabo32)
[![Portfolio](https://img.shields.io/badge/Portafolio-Ver_proyectos-f5c518?style=for-the-badge&logo=firefox&logoColor=black)](#)
[![LinkedIn](https://img.shields.io/badge/LinkedIn-Contactar-0A66C2?style=for-the-badge&logo=linkedin&logoColor=white)](#)

</div>

---

## 📄 Licencia

```
Proyecto desarrollado con fines educativos y de uso interno.
Todos los derechos reservados © Gabriel Torrealba
```

---

<div align="center">

⭐ **Si este proyecto te fue útil, considera dejar una estrella** ⭐

<img src="https://capsule-render.vercel.app/api?type=waving&color=0,f5c518,1a1f2e,0a0b0f&height=100&section=footer" width="100%"/>

</div>
