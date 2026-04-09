<div align="center">

# XenForo Forum — Laravel Edition

### Sistema de Foros Completo · Full-Featured Forum System

**[English](#english-documentation) | [Español](#documentación-en-español)**

---

![Laravel](https://img.shields.io/badge/Laravel-12-FF2D20?style=flat-square&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?style=flat-square&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-5.7+-4479A1?style=flat-square&logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?style=flat-square&logo=bootstrap&logoColor=white)
![Tailwind](https://img.shields.io/badge/Tailwind-4.0-06B6D4?style=flat-square&logo=tailwindcss&logoColor=white)
![License](https://img.shields.io/badge/License-MIT-blue?style=flat-square)
![Tables](https://img.shields.io/badge/DB_Tables-82-orange?style=flat-square)
![Routes](https://img.shields.io/badge/Routes-61-green?style=flat-square)

</div>

---

## Documentación en Español

- [Descripción del Proyecto](#descripción-del-proyecto)
- [Características Completas](#características-completas)
- [Arquitectura del Sistema](#arquitectura-del-sistema)
- [Requisitos e Instalación](#requisitos-e-instalación)
- [Configuración de Base de Datos](#configuración-de-base-de-datos)
- [Esquema Completo de Base de Datos](#esquema-completo-de-base-de-datos)
- [Rutas y Controladores](#rutas-y-controladores)
- [Modelos Eloquent](#modelos-eloquent)
- [Despliegue en Producción](#despliegue-en-producción)
- [Guía de Uso](#guía-de-uso)
- [Administración del Foro](#administración-del-foro)
- [Resolución de Problemas](#resolución-de-problemas)

---

## Descripción del Proyecto

**XenForo Forum** es un sistema de foros completo construido sobre **Laravel 12**, que replica la interfaz y funcionalidad de XenForo con un tema oscuro moderno. No es un plugin ni una extensión — es una aplicación Laravel independiente y lista para producción.

| Componente | Tecnología |
|---|---|
| **Backend** | Laravel 12 · PHP 8.2+ |
| **Frontend** | Bootstrap 5.3 · Tailwind CSS 4.0 · Font Awesome 6 |
| **Base de Datos** | MySQL 5.7+ / MariaDB 10.2+ |
| **Build Tool** | Vite 7.0 |
| **Plantillas** | Blade (Laravel) |

**Métricas del proyecto:**
- 82 tablas en base de datos
- 61 rutas web
- 16 modelos Eloquent
- 5 controladores con 30+ métodos
- 19 plantillas Blade

---

## Características Completas

### Foro
- Estructura jerárquica de categorías y foros (árbol anidado con LFT/RGT — Nested Set)
- Hilos de discusión con respuestas ilimitadas
- Hilos fijados (sticky) y prefijos de hilo (`[SOLVED]`, `[BUG]`, etc.)
- Soporte BBCode: `[b]`, `[i]`, `[u]`, `[url]`, `[img]`, `[quote]`, `[code]`
- Marcadores de lectura por hilo y por foro
- Suscripciones a hilos y foros con notificaciones
- Búsqueda full-text en títulos y contenido
- Paginación en hilos, posts y lista de miembros
- Página "¿Qué hay de nuevo?" con actividad reciente

### Sistema de Reacciones
- 6 tipos de reacciones: Like 👍 Love ❤️ Haha 😂 Wow 😮 Sad 😢 Angry 😡
- Reacciones en posts y hilos
- Puntuación de reacción por usuario
- Conteo de reacciones por tipo

### Sistema de Usuarios
- Registro con validación (username único, email único, mínimo 8 caracteres)
- Login por username o email
- "Recuérdame" con token seguro
- 4 grupos de usuario: Visitante, Registrado, Moderador, Administrador
- Perfil público: bio, avatar, sitio web, ubicación, firma, fecha de nacimiento
- Configuración de privacidad granular
- Estado de usuario: valid, email_confirm, moderated, disabled, banned
- Seguir / dejar de seguir usuarios · Lista de ignorados

### Mensajes Privados
- Conversaciones con múltiples destinatarios
- Historial completo de mensajes · Estado de lectura por participante
- Marcar como favorita · Eliminación de conversaciones

### Notificaciones / Alertas
- Alertas por respuesta, reacción, mención y mensaje privado
- Configuración de opt-out por tipo · Contador en barra de navegación

### Moderación
- Sistema de advertencias con fecha de expiración
- Bans de usuario (temporales y permanentes) · Bans por email e IP
- Cola de moderación · Soft delete con registro de auditoría
- Historial de ediciones · Log de acciones de moderadores y admins

### Características Adicionales
- Encuestas (polls) · Sistema de adjuntos · Reportes de contenido
- Borradores guardados · Muro de perfil · Trofeos y logros
- Etiquetas (tags) en hilos · Marcadores (bookmarks) con etiquetas
- Estadísticas del foro en tiempo real

---

## Arquitectura del Sistema

```
┌─────────────────────────────────────────────────────────┐
│                    NAVEGADOR WEB                        │
│        Bootstrap 5.3 · Tailwind 4.0 · Font Awesome 6   │
└─────────────────────────────┬───────────────────────────┘
                              │ HTTP/HTTPS
                              ▼
┌─────────────────────────────────────────────────────────┐
│              LARAVEL 12 (PHP 8.2+)                      │
│                                                         │
│   Routes (web.php) ──► Controllers ──► Models           │
│   AuthController · ForumController                      │
│   ProfileController · ConversationController            │
│                                                         │
│   16 Modelos Eloquent · 19 Vistas Blade                 │
└─────────────────────────────┬───────────────────────────┘
                              │ PDO / MySQL
                              ▼
┌─────────────────────────────────────────────────────────┐
│           MySQL 5.7+ / MariaDB 10.2+                    │
│           Base de datos: xenforo_forum                  │
│   82 tablas · UTF-8MB4 · Índices FULLTEXT              │
└─────────────────────────────────────────────────────────┘
```

### Estructura de Directorios

```
xenforo-forum/
├── app/
│   ├── Http/Controllers/
│   │   ├── AuthController.php           # Login, registro, logout
│   │   ├── ForumController.php          # Foros, hilos, posts, búsqueda
│   │   ├── ProfileController.php        # Perfiles, cuenta, alertas
│   │   ├── ConversationController.php   # Mensajes privados
│   │   └── Controller.php              # Base
│   └── Models/                         # 16 modelos Eloquent
│
├── routes/
│   └── web.php                         # 61 rutas web
│
├── resources/
│   ├── views/                          # 19 plantillas Blade
│   │   ├── layouts/app.blade.php       # Layout con tema oscuro
│   │   ├── forum/                      # Vistas del foro (7 vistas)
│   │   ├── auth/                       # Login y registro
│   │   ├── profile/                    # Perfil, cuenta, alertas
│   │   └── conversations/              # Mensajes privados
│   ├── css/app.css                     # Variables tema oscuro + Tailwind
│   └── js/app.js                       # JavaScript / Axios
│
├── database/
│   ├── migrations/                     # Migraciones Laravel base
│   └── seeders/                        # AdminUserSeeder, DatabaseSeeder
│
├── forum_database.sql                  # ★ Esquema completo (82 tablas)
├── reset_admin.php                     # Script: resetear contraseña admin
├── update_superadmin.php               # Script: actualizar super admin
├── seed_forums.php                     # Script: sembrar foros de ejemplo
└── CREDENCIALES.txt                    # Credenciales por defecto
```

---

## Requisitos e Instalación

### Requisitos del Sistema

| Requisito | Mínimo | Recomendado |
|---|---|---|
| PHP | 8.2 | 8.3 |
| MySQL | 5.7 | 8.0 |
| MariaDB | 10.2 | 10.11 |
| Composer | 2.x | latest |
| Node.js | 18 | 20 LTS |

**Extensiones PHP requeridas:** `BCMath`, `Ctype`, `Fileinfo`, `JSON`, `Mbstring`, `OpenSSL`, `PDO`, `PDO_MySQL`, `Tokenizer`, `XML`

### Instalación Paso a Paso

#### Paso 1 — Crear la base de datos MySQL

```sql
-- Conectar a MySQL
mysql -u root -p

-- Crear base de datos y usuario
CREATE DATABASE xenforo_forum CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'forum_user'@'localhost' IDENTIFIED BY 'tu_password_seguro';
GRANT ALL PRIVILEGES ON xenforo_forum.* TO 'forum_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;

-- Importar el esquema completo (82 tablas)
mysql -u forum_user -p xenforo_forum < forum_database.sql
```

#### Paso 2 — Configurar el proyecto

```bash
# Instalar dependencias PHP
composer install

# Copiar configuración
cp .env.example .env

# Generar clave de aplicación
php artisan key:generate
```

#### Paso 3 — Configurar `.env`

```dotenv
APP_NAME="XenForo Forum"
APP_ENV=local
APP_KEY=          # Generado automáticamente
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=xenforo_forum
DB_USERNAME=forum_user
DB_PASSWORD=tu_password_seguro

SESSION_DRIVER=file
CACHE_STORE=file
QUEUE_CONNECTION=database
```

#### Paso 4 — Iniciar el servidor

```bash
# Solo localhost
php artisan serve

# Accesible en red local
php artisan serve --host=0.0.0.0 --port=8000
```

#### Credenciales iniciales

| Campo | Valor |
|---|---|
| URL | http://localhost:8000 |
| Usuario Admin | `Admin` |
| Contraseña | `admin123` |
| Email | `admin@forum.com` |

> **Importante:** Cambia la contraseña del administrador inmediatamente.

---

## Configuración de Base de Datos

### Importar el esquema

```bash
# Importar las 82 tablas
mysql -u root -p xenforo_forum < forum_database.sql

# Verificar que se crearon correctamente
mysql -u root -p -e "SELECT COUNT(*) AS total FROM information_schema.tables WHERE table_schema = 'xenforo_forum';"
# Resultado esperado: 82
```

### Scripts de utilidad incluidos

```bash
# Crear estructura de foros de ejemplo (categorías, sub-foros)
php seed_forums.php

# Resetear contraseña del admin a "admin123"
php reset_admin.php

# Actualizar contraseña del super admin
php update_superadmin.php
```

---

## Esquema Completo de Base de Datos

El archivo `forum_database.sql` contiene **82 tablas** organizadas en 16 módulos. Todas usan el prefijo `xf_`.

### Resumen por módulo

| Módulo | Tablas | Tablas principales |
|---|---|---|
| Usuarios | 6 | `xf_user`, `xf_user_profile`, `xf_user_authenticate` |
| Grupos y Permisos | 8 | `xf_user_group`, `xf_permission` |
| Estructura de Nodos | 5 | `xf_node`, `xf_forum`, `xf_category` |
| Hilos y Posts | 8 | `xf_thread`, `xf_post`, `xf_thread_prefix` |
| Reacciones | 2 | `xf_reaction`, `xf_reaction_content` |
| Mensajes Privados | 4 | `xf_conversation_master`, `xf_conversation_message` |
| Alertas | 2 | `xf_user_alert`, `xf_user_alert_optout` |
| Adjuntos | 3 | `xf_attachment`, `xf_attachment_data` |
| Moderación | 7 | `xf_warning`, `xf_user_ban`, `xf_approval_queue` |
| Búsqueda Full-Text | 1 | `xf_search_index` (FULLTEXT en título + mensaje) |
| Actividad | 6 | `xf_session`, `xf_user_follow`, `xf_thread_watch` |
| Trofeos | 2 | `xf_trophy`, `xf_user_trophy` |
| Encuestas | 3 | `xf_poll`, `xf_poll_response`, `xf_poll_vote` |
| Tags y Marcadores | 5 | `xf_tag`, `xf_bookmark_item` |
| Reportes | 2 | `xf_report`, `xf_report_comment` |
| Sistema y Config | 12 | `xf_option`, `xf_admin_log`, `xf_cron_entry`, `xf_style` |

---

### Módulo 1: Usuarios — Tablas detalladas

#### `xf_user` — Cuentas de usuario
```sql
user_id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY
username        VARCHAR(50) UNIQUE NOT NULL
email           VARCHAR(120) UNIQUE NOT NULL
custom_title    VARCHAR(100)
timezone        VARCHAR(50) DEFAULT 'UTC'
user_state      ENUM('valid','email_confirm','moderated','disabled','banned','rejected')
is_admin        TINYINT(3) DEFAULT 0
is_moderator    TINYINT(3) DEFAULT 0
is_staff        TINYINT(3) DEFAULT 0
is_banned       TINYINT(3) DEFAULT 0
avatar_date     INT UNSIGNED DEFAULT 0
gravatar        VARCHAR(250)
register_date   INT UNSIGNED DEFAULT 0    -- Unix timestamp
last_activity   INT UNSIGNED DEFAULT 0
```

#### `xf_user_authenticate` — Hash de contraseñas
```sql
user_id         INT UNSIGNED PRIMARY KEY (FK → xf_user)
scheme_class    VARCHAR(100)   -- clase de hashing (bcrypt)
data            MEDIUMBLOB     -- hash serializado bcrypt(12)
remember_key    VARCHAR(32)    -- token de "recuérdame"
```

#### `xf_user_profile` — Perfil extendido
```sql
user_id         INT UNSIGNED PRIMARY KEY (FK → xf_user)
dob_day         SMALLINT · dob_month SMALLINT · dob_year SMALLINT
signature       MEDIUMTEXT
website         VARCHAR(200)
location        VARCHAR(100)
about           MEDIUMTEXT
banner_date     INT UNSIGNED DEFAULT 0
```

#### `xf_user_privacy` — Privacidad granular
```sql
user_id                          INT UNSIGNED PRIMARY KEY
allow_view_profile               ENUM('everyone','members','followed','none')
allow_post_profile               ENUM('everyone','members','followed','none')
allow_send_personal_conversation ENUM('everyone','members','followed','none')
```

---

### Módulo 2: Grupos de Usuario

#### `xf_user_group`
```sql
user_group_id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY
title                   VARCHAR(50) NOT NULL
display_style_priority  SMALLINT UNSIGNED DEFAULT 0
username_css            VARCHAR(250)    -- CSS para mostrar username del grupo
user_title              VARCHAR(100)
banner_css_class        VARCHAR(100)
banner_text             VARCHAR(100)
```

**Grupos predefinidos:**
| ID | Nombre | Rol |
|---|---|---|
| 1 | Unregistered | Visitantes sin sesión |
| 2 | Registered | Usuarios con cuenta |
| 3 | Moderating | Moderadores |
| 4 | Administrative | Administradores totales |

---

### Módulo 3: Estructura de Nodos (Nested Set)

El sistema de nodos usa el algoritmo **Nested Set** para jerarquías eficientes.

#### `xf_node` — Árbol jerárquico
```sql
node_id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY
title           VARCHAR(50) NOT NULL
description     TEXT
node_name       VARCHAR(50) UNIQUE
node_type_id    VARCHAR(25)    -- 'Category', 'Forum', 'Page', 'LinkForum'
parent_node_id  INT UNSIGNED DEFAULT 0
lft             INT UNSIGNED DEFAULT 0    -- Límite izquierdo Nested Set
rgt             INT UNSIGNED DEFAULT 0    -- Límite derecho Nested Set
depth           SMALLINT UNSIGNED DEFAULT 0
display_order   INT UNSIGNED DEFAULT 1
display_in_list TINYINT(3) DEFAULT 1
```

#### `xf_forum` — Datos de foro
```sql
node_id                 INT UNSIGNED PRIMARY KEY (FK → xf_node)
discussion_count        INT UNSIGNED DEFAULT 0
message_count           INT UNSIGNED DEFAULT 0
last_post_date          INT UNSIGNED DEFAULT 0
last_post_user_id       INT UNSIGNED DEFAULT 0
last_post_username      VARCHAR(50)
last_thread_id          INT UNSIGNED DEFAULT 0
last_thread_title       VARCHAR(150)
forum_type_id           VARCHAR(25) DEFAULT 'discussion'
allow_posting           TINYINT(3) DEFAULT 1
moderate_threads        TINYINT(3) DEFAULT 0
moderate_replies        TINYINT(3) DEFAULT 0
default_sort_order      VARCHAR(25) DEFAULT 'last_post_date'
```

---

### Módulo 4: Hilos y Posts

#### `xf_thread` — Hilos de discusión
```sql
thread_id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY
node_id             INT UNSIGNED NOT NULL (FK → xf_node)
title               VARCHAR(150) NOT NULL
user_id             INT UNSIGNED DEFAULT 0
username            VARCHAR(50)
post_date           INT UNSIGNED DEFAULT 0
reply_count         INT UNSIGNED DEFAULT 0
view_count          INT UNSIGNED DEFAULT 0
sticky              TINYINT(3) DEFAULT 0
discussion_state    ENUM('visible','moderated','deleted') DEFAULT 'visible'
discussion_open     TINYINT(3) DEFAULT 1
last_post_date      INT UNSIGNED DEFAULT 0
last_post_user_id   INT UNSIGNED DEFAULT 0
prefix_id           SMALLINT UNSIGNED DEFAULT 0
tags                MEDIUMBLOB     -- JSON de etiquetas
vote_score          INT DEFAULT 0
```

#### `xf_post` — Posts/Mensajes
```sql
post_id             INT UNSIGNED AUTO_INCREMENT PRIMARY KEY
thread_id           INT UNSIGNED NOT NULL (FK → xf_thread)
user_id             INT UNSIGNED DEFAULT 0
username            VARCHAR(50)
post_date           INT UNSIGNED DEFAULT 0
message             MEDIUMTEXT NOT NULL    -- Contenido en BBCode
message_state       ENUM('visible','moderated','deleted') DEFAULT 'visible'
position            INT UNSIGNED DEFAULT 0
last_edit_date      INT UNSIGNED DEFAULT 0
edit_count          SMALLINT UNSIGNED DEFAULT 0
reaction_score      INT DEFAULT 0
```

---

### Módulo 5: Reacciones

**Reacciones predefinidas:**
| ID | Nombre | Icono | Score |
|---|---|---|---|
| 1 | Like | 👍 | +1 |
| 2 | Love | ❤️ | +1 |
| 3 | Haha | 😂 | +1 |
| 4 | Wow | 😮 | +1 |
| 5 | Sad | 😢 | -1 |
| 6 | Angry | 😡 | -1 |

#### `xf_reaction_content` — Reacciones aplicadas
```sql
reaction_content_id     INT UNSIGNED AUTO_INCREMENT PRIMARY KEY
reaction_id             SMALLINT UNSIGNED (FK → xf_reaction)
content_type            VARCHAR(25)    -- 'post', 'thread', etc.
content_id              INT UNSIGNED
reaction_user_id        INT UNSIGNED   -- quién reaccionó
reaction_date           INT UNSIGNED
is_counted              TINYINT(3) DEFAULT 1
```

---

### Módulo 6: Mensajes Privados

#### `xf_conversation_master`
```sql
conversation_id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY
title                   VARCHAR(150) NOT NULL
user_id                 INT UNSIGNED DEFAULT 0    -- Creador
start_date              INT UNSIGNED DEFAULT 0
last_message_date       INT UNSIGNED DEFAULT 0
open_invite             TINYINT(3) DEFAULT 0
conversation_open       TINYINT(3) DEFAULT 1
reply_count             INT UNSIGNED DEFAULT 0
recipient_count         SMALLINT UNSIGNED DEFAULT 0
```

#### `xf_conversation_recipient` — Participantes
```sql
conversation_id     INT UNSIGNED (FK)
user_id             INT UNSIGNED
recipient_state     ENUM('active','deleted','deleted_ignored') DEFAULT 'active'
last_read_date      INT UNSIGNED DEFAULT 0
is_starred          TINYINT(3) DEFAULT 0
PRIMARY KEY (conversation_id, user_id)
```

---

### Módulo 7: Alertas

#### `xf_user_alert`
```sql
alert_id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY
alerted_user_id     INT UNSIGNED NOT NULL    -- Destinatario
user_id             INT UNSIGNED DEFAULT 0   -- Remitente
username            VARCHAR(50)
content_type        VARCHAR(25)    -- 'post', 'conversation', 'thread'
content_id          INT UNSIGNED
action              VARCHAR(30)    -- 'reply', 'react', 'mention', 'insert'
event_date          INT UNSIGNED DEFAULT 0
view_date           INT UNSIGNED DEFAULT 0
read_date           INT UNSIGNED DEFAULT 0
auto_read           TINYINT(3) DEFAULT 1
extra_data          BLOB           -- JSON con datos adicionales
```

---

### Módulo 10: Búsqueda Full-Text

#### `xf_search_index`
```sql
content_type    VARCHAR(25)
content_id      INT UNSIGNED
title           VARCHAR(250)
message         MEDIUMTEXT
metadata        MEDIUMTEXT
user_id         INT UNSIGNED
item_date       INT UNSIGNED
discussion_id   INT UNSIGNED
FULLTEXT INDEX idx_title_message (title, message)
PRIMARY KEY (content_type, content_id)
```

---

### Relaciones del Esquema

```
xf_user (1) ─────────< (N) xf_thread
xf_user (1) ─────────< (N) xf_post
xf_user (1) ─────────< (1) xf_user_profile
xf_user (1) ─────────< (1) xf_user_authenticate
xf_user (1) ─────────< (N) xf_user_alert

xf_node (1) ─────────< (N) xf_node (parent_node_id — jerárquico)
xf_node (1) ─────────< (1) xf_forum / xf_category / xf_page

xf_forum (1) ────────< (N) xf_thread
xf_thread (1) ───────< (N) xf_post

xf_reaction (1) ─────< (N) xf_reaction_content
xf_user (1) ─────────< (N) xf_reaction_content (quien reaccionó)

xf_conversation_master (1) ──< (N) xf_conversation_message
xf_conversation_master (N) ──< (N) xf_user (via xf_conversation_recipient)
```

---

## Rutas y Controladores

### Rutas Públicas (sin login requerido)

| Método | Ruta | Controlador | Descripción |
|---|---|---|---|
| GET | `/` | ForumController@index | Inicio del foro |
| GET | `/forums/{id}-{slug?}` | ForumController@showForum | Ver foro y sus hilos |
| GET | `/threads/{id}-{slug?}` | ForumController@showThread | Ver hilo y posts |
| GET | `/whats-new` | ForumController@whatsNew | Actividad reciente |
| GET | `/members` | ForumController@members | Lista de miembros |
| GET | `/members/{id}-{slug?}` | ProfileController@show | Perfil de usuario |
| GET | `/search` | ForumController@search | Búsqueda full-text |
| GET | `/login` | AuthController@showLogin | Formulario de login |
| GET | `/register` | AuthController@showRegister | Formulario de registro |

### Rutas de Autenticación

| Método | Ruta | Acción |
|---|---|---|
| POST | `/login` | Validar credenciales y crear sesión |
| POST | `/register` | Crear cuenta nueva |
| POST | `/logout` | Destruir sesión |

### Rutas Protegidas (requieren login)

| Método | Ruta | Descripción |
|---|---|---|
| GET | `/forums/{id}/create-thread` | Formulario de nuevo hilo |
| POST | `/forums/{id}/create-thread` | Guardar nuevo hilo |
| POST | `/threads/{id}/reply` | Publicar respuesta |
| GET/POST | `/account` | Ver/actualizar ajustes de cuenta |
| GET/POST | `/account/password` | Cambiar contraseña |
| GET | `/alerts` | Ver notificaciones |
| POST | `/alerts/mark-read` | Marcar alertas como leídas |
| GET | `/conversations` | Lista de conversaciones |
| GET | `/conversations/create` | Nueva conversación |
| POST | `/conversations` | Crear conversación |
| GET | `/conversations/{id}` | Ver conversación |
| POST | `/conversations/{id}/reply` | Responder en conversación |

---

## Modelos Eloquent

| Modelo | Tabla | Relaciones y métodos clave |
|---|---|---|
| `User` | `xf_user` | profile, authenticate, group, threads, posts, alerts, conversations |
| `UserProfile` | `xf_user_profile` | user · Accessors: birthday, age |
| `UserAuthenticate` | `xf_user_authenticate` | setPassword(), verifyPassword() |
| `UserGroup` | `xf_user_group` | users |
| `UserOption` | `xf_user_option` | user |
| `UserPrivacy` | `xf_user_privacy` | user |
| `UserAlert` | `xf_user_alert` | user, alertedUser · isRead() |
| `Node` | `xf_node` | parent, children, forum · isForum(), isCategory() |
| `Forum` | `xf_forum` | node, threads |
| `Category` | `xf_category` | node |
| `Thread` | `xf_thread` | forum, user, posts · isOpen(), scopes: visible(), sticky() |
| `Post` | `xf_post` | thread, user, reactions · parsed_message (BBCode→HTML) |
| `Reaction` | `xf_reaction` | reactionContents · getIcon() |
| `ReactionContent` | `xf_reaction_content` | reaction, user, content |
| `ConversationMaster` | `xf_conversation_master` | messages, recipients |
| `ConversationMessage` | `xf_conversation_message` | conversation, user |

---

## Despliegue en Producción

### Variables de entorno para producción

```dotenv
APP_ENV=production
APP_DEBUG=false
APP_URL=https://tudominio.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=xenforo_forum
DB_USERNAME=forum_user
DB_PASSWORD=password_muy_seguro

SESSION_DRIVER=database
CACHE_STORE=redis
QUEUE_CONNECTION=redis

LOG_CHANNEL=stack
LOG_LEVEL=error

BCRYPT_ROUNDS=12
```

### Nginx

```nginx
server {
    listen 80;
    server_name tudominio.com;
    root /var/www/xenforo-forum/public;
    index index.php;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.3-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

### Optimización para producción

```bash
# Dependencias sin desarrollo
composer install --optimize-autoloader --no-dev

# Cachear todo
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache

# Permisos
chmod -R 755 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache

# Assets frontend
npm run build
```

---

## Guía de Uso

### Para Visitantes (sin cuenta)
- Navegar por categorías y foros
- Leer hilos y posts · Ver perfiles · Usar la búsqueda

### Para Usuarios Registrados

1. **Registro:** ir a `/register` — ingresar username, email y contraseña (mín. 8 caracteres)
2. **Login:** ir a `/login` — ingresar username o email + contraseña
3. **Crear hilo:** entrar a cualquier foro → botón "Post new thread"
4. **Responder:** abrir un hilo → formulario de respuesta al pie de página
5. **Editar perfil:** `/account` — bio, ubicación, firma, sitio web
6. **Cambiar contraseña:** `/account/password`
7. **Mensajes privados:** `/conversations` → "Start a conversation"
8. **Notificaciones:** icono de campana 🔔 en la barra de navegación → `/alerts`
9. **Búsqueda:** barra de búsqueda o `/search?q=término`

### BBCode en Posts

```
[b]Texto en negrita[/b]
[i]Texto en cursiva[/i]
[u]Texto subrayado[/u]
[url=https://ejemplo.com]Texto del enlace[/url]
[url]https://ejemplo.com[/url]
[img]https://ejemplo.com/imagen.jpg[/img]
[quote=Usuario]Texto citado[/quote]
[code]echo "Código PHP";[/code]
```

### Tema Oscuro — Variables CSS personalizables

```css
:root {
    --xf-primary:    #4a90d9;   /* Azul principal (botones, links) */
    --xf-dark:       #1a1d21;   /* Fondo de página */
    --xf-darker:     #13161a;   /* Fondo más oscuro (navbar, footer) */
    --xf-card:       #212529;   /* Fondo de tarjetas */
    --xf-border:     #373b3e;   /* Color de bordes */
    --xf-text:       #e9ecef;   /* Texto principal */
    --xf-text-muted: #adb5bd;   /* Texto secundario */
}
```

---

## Administración del Foro

### Gestión de usuarios vía SQL

```sql
-- Promover usuario a administrador
UPDATE xf_user SET is_admin = 1, user_group_id = 4 WHERE username = 'NombreUsuario';

-- Promover a moderador
UPDATE xf_user SET is_moderator = 1, user_group_id = 3 WHERE username = 'NombreUsuario';

-- Banear usuario permanentemente
UPDATE xf_user SET is_banned = 1, user_state = 'banned' WHERE username = 'NombreUsuario';
INSERT INTO xf_user_ban (user_id, ban_user_id, ban_date, end_date, user_reason, triggered_by)
SELECT user_id, 1, UNIX_TIMESTAMP(), 0, 'Violación de normas', 0
FROM xf_user WHERE username = 'NombreUsuario';

-- Ver estadísticas del foro
SELECT
    (SELECT COUNT(*) FROM xf_user WHERE user_state = 'valid') AS usuarios,
    (SELECT COUNT(*) FROM xf_thread WHERE discussion_state = 'visible') AS hilos,
    (SELECT COUNT(*) FROM xf_post WHERE message_state = 'visible') AS posts,
    (SELECT COUNT(*) FROM xf_node WHERE node_type_id = 'Forum') AS foros;

-- Ver usuarios en línea (últimos 15 minutos)
SELECT u.username, FROM_UNIXTIME(sa.view_date) AS visto, sa.ip
FROM xf_session_activity sa
JOIN xf_user u ON sa.user_id = u.user_id
WHERE sa.view_date > UNIX_TIMESTAMP() - 900;
```

---

## Resolución de Problemas

### "Access denied for user"
```bash
GRANT ALL PRIVILEGES ON xenforo_forum.* TO 'forum_user'@'localhost';
FLUSH PRIVILEGES;
```

### Error 500 — sin detalles
```bash
# 1. Ver logs
tail -100 storage/logs/laravel.log

# 2. Permisos
chmod -R 775 storage bootstrap/cache

# 3. Limpiar caché completo
php artisan optimize:clear
```

### "Class not found" / Composer
```bash
composer dump-autoload
php artisan clear-compiled
```

### Sesiones no funcionan
```bash
# Verificar que la carpeta existe y tiene permisos
chmod -R 775 storage/framework/sessions
# O usar sesiones en base de datos: SESSION_DRIVER=database
```

### Las 82 tablas no aparecen
```bash
# IMPORTANTE: las migraciones de Laravel NO crean el esquema XenForo
# El esquema se importa directamente con:
mysql -u root -p xenforo_forum < forum_database.sql
```

---

---

## English Documentation

- [Project Description](#project-description)
- [Full Feature Set](#full-feature-set)
- [Requirements & Installation](#requirements--installation)
- [Database Setup](#database-setup)
- [Complete Database Schema](#complete-database-schema)
- [Routes & Controllers](#routes--controllers)
- [Production Deployment](#production-deployment)
- [Usage Guide](#usage-guide)
- [Troubleshooting](#troubleshooting)

---

## Project Description

**XenForo Forum** is a complete forum system built on **Laravel 12**, replicating XenForo's interface and functionality with a modern dark theme. It is a standalone, production-ready Laravel application — not a plugin or extension.

**Project metrics:** 82 DB tables · 61 routes · 16 Eloquent models · 5 controllers · 19 Blade templates

---

## Full Feature Set

### Forum
- Hierarchical category/forum structure (Nested Set with LFT/RGT)
- Unlimited threads and replies · Sticky threads · Thread prefixes
- BBCode: `[b]`, `[i]`, `[u]`, `[url]`, `[img]`, `[quote]`, `[code]`
- Read markers per thread/forum · Thread and forum subscriptions
- Full-text search · Pagination · "What's New" activity page

### Reactions
6 types: Like 👍 Love ❤️ Haha 😂 Wow 😮 Sad 😢 Angry 😡 with per-user reaction scores

### Users
- Register/Login (username or email) · "Remember me" token
- 4 groups: Unregistered, Registered, Moderating, Administrative
- Full profiles: bio, avatar, location, signature, birthdate
- Granular privacy settings · Follow/ignore users
- User states: valid, email_confirm, moderated, disabled, banned

### Private Messaging
Multi-recipient conversations · Read status · Star favorites · Soft delete

### Alerts
Alerts for replies, reactions, mentions, and PMs · Opt-out per type

### Moderation
Warnings with expiry · User/email/IP bans · Moderation queue · Soft delete audit log · Edit history · Action logs

### Additional
Polls · Attachments · Content reports · Drafts · Profile wall · Trophies · Tags · Bookmarks · Forum statistics

---

## Requirements & Installation

```
PHP 8.2+  |  MySQL 5.7+ or MariaDB 10.2+  |  Composer 2.x  |  Node.js 18+
Extensions: BCMath, Ctype, JSON, Mbstring, OpenSSL, PDO, PDO_MySQL, Tokenizer, XML
```

### Installation

```bash
# 1. Create database
mysql -u root -p -e "CREATE DATABASE xenforo_forum CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
mysql -u root -p xenforo_forum < forum_database.sql

# 2. Install dependencies
composer install
cp .env.example .env
php artisan key:generate

# 3. Configure .env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=xenforo_forum
DB_USERNAME=your_user
DB_PASSWORD=your_password

# 4. Start server
php artisan serve
```

**Default credentials:** `Admin` / `admin123` — Change immediately after first login.

---

## Database Setup

```bash
# Import all 82 tables
mysql -u root -p xenforo_forum < forum_database.sql

# Verify count (should be 82)
mysql -u root -p -e "SELECT COUNT(*) FROM information_schema.tables WHERE table_schema='xenforo_forum';"

# Seed sample forums
php seed_forums.php

# Reset admin password to "admin123"
php reset_admin.php
```

---

## Complete Database Schema

**82 tables** organized in 16 modules, all prefixed with `xf_`.

| Module | Tables | Key Tables |
|---|---|---|
| Users | 6 | `xf_user`, `xf_user_profile`, `xf_user_authenticate` |
| Groups & Permissions | 8 | `xf_user_group`, `xf_permission` |
| Node Structure | 5 | `xf_node`, `xf_forum`, `xf_category` |
| Threads & Posts | 8 | `xf_thread`, `xf_post`, `xf_thread_prefix` |
| Reactions | 2 | `xf_reaction`, `xf_reaction_content` |
| Private Messages | 4 | `xf_conversation_master`, `xf_conversation_message` |
| Alerts | 2 | `xf_user_alert`, `xf_user_alert_optout` |
| Attachments | 3 | `xf_attachment`, `xf_attachment_data` |
| Moderation | 7 | `xf_warning`, `xf_user_ban`, `xf_approval_queue` |
| Full-Text Search | 1 | `xf_search_index` (FULLTEXT index) |
| Activity Tracking | 6 | `xf_session`, `xf_user_follow`, `xf_thread_watch` |
| Trophies | 2 | `xf_trophy`, `xf_user_trophy` |
| Polls | 3 | `xf_poll`, `xf_poll_response`, `xf_poll_vote` |
| Tags & Bookmarks | 5 | `xf_tag`, `xf_bookmark_item` |
| Reports | 2 | `xf_report`, `xf_report_comment` |
| System & Config | 12 | `xf_option`, `xf_admin_log`, `xf_style`, `xf_cron_entry` |

### Default User Groups

| ID | Name | Role |
|---|---|---|
| 1 | Unregistered | Guest visitors |
| 2 | Registered | Logged-in users |
| 3 | Moderating | Forum moderators |
| 4 | Administrative | Full administrators |

---

## Routes & Controllers

### Public Routes

| Method | Route | Description |
|---|---|---|
| GET | `/` | Forum homepage |
| GET | `/forums/{id}` | View forum with threads |
| GET | `/threads/{id}` | View thread with posts |
| GET | `/whats-new` | Recent activity |
| GET | `/members` | Member list |
| GET | `/members/{id}` | User profile |
| GET | `/search` | Full-text search |

### Protected Routes (require login)

| Method | Route | Description |
|---|---|---|
| GET/POST | `/forums/{id}/create-thread` | Create new thread |
| POST | `/threads/{id}/reply` | Post a reply |
| GET/POST | `/account` | Account settings |
| GET/POST | `/account/password` | Change password |
| GET/POST | `/alerts` | View/mark notifications |
| GET/POST | `/conversations` | Private messages |

---

## Production Deployment

```bash
# 1. Set production environment
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com

# 2. Optimize
composer install --optimize-autoloader --no-dev
php artisan config:cache
php artisan route:cache
php artisan view:cache
chmod -R 755 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
npm run build
```

**Nginx config:** Point root to `/public`, add `try_files $uri $uri/ /index.php?$query_string;`

---

## Usage Guide

### BBCode in Posts
```
[b]Bold[/b]  [i]Italic[/i]  [u]Underline[/u]
[url=https://site.com]Link text[/url]
[img]https://site.com/image.jpg[/img]
[quote=User]Quoted text[/quote]
[code]echo "code here";[/code]
```

### Admin SQL Commands
```sql
-- Promote to admin
UPDATE xf_user SET is_admin=1, user_group_id=4 WHERE username='Username';

-- Ban user
UPDATE xf_user SET is_banned=1, user_state='banned' WHERE username='Username';

-- View online users (last 15 min)
SELECT u.username FROM xf_session_activity sa
JOIN xf_user u ON sa.user_id=u.user_id
WHERE sa.view_date > UNIX_TIMESTAMP()-900;
```

---

## Troubleshooting

| Issue | Fix |
|---|---|
| Access denied MySQL | Check `.env` credentials, grant privileges |
| Error 500 | Check `storage/logs/laravel.log`, fix permissions |
| Class not found | `composer dump-autoload` |
| Tables missing | Import: `mysql -u root -p xenforo_forum < forum_database.sql` |
| Cache issues | `php artisan optimize:clear` |

---

## License

MIT License — See [LICENSE](LICENSE) for details.

---

<div align="center">

Developed by **[KONDORDEVSECURITYCORP](https://github.com/KONDORDEVSECURITYCORP)**

</div>
