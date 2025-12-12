# Instituto - Sistema de Gestion Educativa

Aplicacion web desarrollada con Laravel para la gestion de alumnos de un centro educativo. Incluye landing page publica, sistema de autenticacion y CRUD completo de alumnos.

## Requisitos del Sistema

- PHP >= 8.2
- Composer
- Node.js >= 18
- MySQL o MariaDB
- Docker (opcional)

## Instalacion

### 1. Clonar el repositorio

```bash
git clone <url-del-repositorio>
cd instituto
```

### 2. Instalar dependencias de PHP

```bash
composer install
```

### 3. Instalar dependencias de Node.js

```bash
npm install
```

### 4. Configurar el entorno

```bash
cp .env.example .env
php artisan key:generate
```

Editar el archivo `.env` con los datos de tu base de datos:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=instituto
DB_USERNAME=tu_usuario
DB_PASSWORD=tu_password
```

### 5. Ejecutar migraciones y seeders

```bash
php artisan migrate
php artisan db:seed
```

### 6. Compilar assets

```bash
npm run build
```

## Ejecucion en Desarrollo

### Opcion 1: Con Docker

```bash
docker compose up -d
npm run dev
php artisan serve
```

### Opcion 2: Sin Docker

```bash
npm run dev
php artisan serve
```

La aplicacion estara disponible en: http://localhost:8000

## Credenciales de Prueba

- **Email:** admin@instituto.com
- **Password:** password

## Comandos Artisan Utilizados

```bash
# Crear proyecto Laravel
composer create-project laravel/laravel instituto

# Instalar Laravel Breeze para autenticacion
composer require laravel/breeze --dev
php artisan breeze:install blade

# Crear modelo, migracion y controlador de Alumno
php artisan make:model Alumno -mcr

# Crear seeder
php artisan make:seeder AlumnoSeeder

# Crear middleware para idiomas
php artisan make:middleware SetLocale

# Crear controlador de idiomas
php artisan make:controller LanguageController

# Ejecutar migraciones
php artisan migrate

# Ejecutar seeders
php artisan db:seed

# Limpiar cache
php artisan cache:clear
php artisan config:clear
php artisan view:clear

# Generar clave de aplicacion
php artisan key:generate
```

## Estructura del Proyecto

```
instituto/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AlumnoController.php    # CRUD de alumnos
│   │   │   ├── LanguageController.php  # Cambio de idioma
│   │   │   └── ProfileController.php   # Perfil de usuario
│   │   └── Middleware/
│   │       └── SetLocale.php           # Middleware de idiomas
│   └── Models/
│       ├── Alumno.php                  # Modelo de alumno
│       └── User.php                    # Modelo de usuario
├── database/
│   ├── migrations/
│   │   └── create_alumnos_table.php    # Migracion de alumnos
│   └── seeders/
│       └── DatabaseSeeder.php          # Datos de prueba
├── lang/
│   ├── es/                             # Traducciones espanol
│   └── en/                             # Traducciones ingles
├── resources/
│   └── views/
│       ├── alumnos/                    # Vistas CRUD alumnos
│       ├── components/                 # Componentes Blade
│       │   ├── layouts/                # Layout principal
│       │   │   ├── header.blade.php
│       │   │   ├── nav.blade.php
│       │   │   ├── footer.blade.php
│       │   │   └── layout.blade.php
│       │   └── dashboard-card.blade.php
│       ├── main.blade.php              # Landing page
│       ├── about.blade.php             # Pagina About
│       ├── contacto.blade.php          # Pagina Contacto
│       ├── noticias.blade.php          # Pagina Noticias
│       ├── referencias.blade.php       # Pagina Referencias
│       └── dashboard.blade.php         # Panel de control
└── routes/
    └── web.php                         # Rutas de la aplicacion
```

## Funcionalidades

### Paginas Publicas
- Landing page con mensaje de bienvenida
- Pagina About (Sobre Nosotros)
- Pagina de Contacto
- Pagina de Noticias
- Pagina de Referencias

### Sistema de Autenticacion
- Registro de usuarios
- Inicio de sesion
- Cierre de sesion
- Proteccion de rutas privadas

### Gestion de Alumnos (CRUD)
- Listar todos los alumnos
- Crear nuevo alumno
- Ver detalles del alumno
- Editar alumno existente
- Eliminar alumno

### Campos del Alumno
- Nombre
- Apellidos
- Email (unico)
- DNI (unico)
- Fecha de nacimiento

### Internacionalizacion (i18n)
- Soporte para Espanol e Ingles
- Selector de idioma en el header

## Tecnologias Utilizadas

- **Backend:** Laravel 11
- **Frontend:** Blade Templates
- **CSS Framework:** TailwindCSS v4
- **UI Components:** DaisyUI
- **Autenticacion:** Laravel Breeze
- **Base de datos:** MySQL

## Autor

Iresh Venugopal

## Licencia

Este proyecto es de uso educativo.