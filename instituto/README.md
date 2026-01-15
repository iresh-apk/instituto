# Instituto - Sistema de Gestión Educativa

Aplicación Laravel con Landing Page y Gestión de Alumnos.

## Requisitos

- PHP >= 8.2
- Composer
- Node.js y npm
- SQLite (incluido)

## Instalación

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

### 5. Configurar base de datos SQLite
Asegúrate de que el archivo `.env` tenga:
```
DB_CONNECTION=sqlite
```

### 6. Ejecutar migraciones y seeders
```bash
php artisan migrate --seed
```

### 7. Compilar assets
```bash
npm run build
```

### 8. Iniciar el servidor de desarrollo
```bash
php artisan serve
```

La aplicación estará disponible en: http://localhost:8000

## Usuario de Prueba

| Campo | Valor |
|-------|-------|
| **Email** | admin@instituto.com |
| **Contraseña** | password |

## Comandos Artisan Utilizados

```bash
# Crear proyecto Laravel
composer create-project laravel/laravel instituto

# Instalar Laravel Breeze para autenticación
composer require laravel/breeze --dev
php artisan breeze:install blade

# Crear modelo, migración y controlador de Alumno
php artisan make:model Alumno -mc

# Crear controlador con recursos CRUD
php artisan make:controller AlumnoController --resource

# Crear middleware para cambio de idioma
php artisan make:middleware SetLocale

# Ejecutar migraciones
php artisan migrate

# Ejecutar migraciones con seeders
php artisan migrate --seed

# Refrescar migraciones (elimina y recrea tablas)
php artisan migrate:fresh --seed

# Limpiar cache de configuración
php artisan config:clear

# Listar rutas
php artisan route:list

# Ejecutar tests
php artisan test

# Iniciar servidor de desarrollo
php artisan serve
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
│   │       └── SetLocale.php           # Middleware de idioma
│   └── Models/
│       ├── Alumno.php                  # Modelo Alumno
│       └── User.php                    # Modelo Usuario
├── database/
│   ├── migrations/                      # Migraciones de BD
│   └── seeders/
│       └── DatabaseSeeder.php          # Seeder con datos de prueba
├── lang/
│   ├── en/messages.php                 # Traducciones inglés
│   └── es/messages.php                 # Traducciones español
├── resources/views/
│   ├── alumnos/                        # Vistas CRUD alumnos
│   │   ├── index.blade.php
│   │   ├── create.blade.php
│   │   ├── edit.blade.php
│   │   └── show.blade.php
│   ├── auth/                           # Vistas de autenticación
│   ├── components/layouts/             # Componentes Blade
│   │   ├── layout.blade.php
│   │   ├── header.blade.php
│   │   ├── nav.blade.php
│   │   └── footer.blade.php
│   ├── main.blade.php                  # Landing page
│   ├── dashboard.blade.php             # Dashboard privado
│   ├── about.blade.php
│   ├── contacto.blade.php
│   ├── noticias.blade.php
│   └── referencias.blade.php
└── routes/
    └── web.php                         # Rutas de la aplicación
```

## Funcionalidades

### Públicas
- Landing Page con mensaje de bienvenida
- Páginas: About, Contacto, Noticias, Referencias
- Cambio de idioma (Español/Inglés)
- Login y Registro

### Privadas (requieren autenticación)
- Dashboard con tarjetas de navegación
- CRUD completo de Alumnos:
  - Listar alumnos
  - Crear nuevo alumno
  - Editar alumno existente
  - Eliminar alumno (con confirmación)
  - Ver detalles del alumno
- Enviar mensaje

## Tecnologías Utilizadas

- **Laravel 12** - Framework PHP
- **Laravel Breeze** - Sistema de autenticación
- **Tailwind CSS** - Framework CSS
- **DaisyUI** - Componentes para Tailwind
- **Blade** - Motor de plantillas
- **SQLite** - Base de datos
- **Spatie Laravel Permission** - Gestión de roles

## Gestión de Roles (Spatie Laravel Permission)

### Roles disponibles
- `student` - Estudiante
- `teacher` - Profesor
- `admin` - Administrador

### Uso en código
```php
// Asignar rol a usuario
$user->assignRole('admin');

// Comprobar rol
if (auth()->user()->hasRole('admin')) {
    // Contenido solo para admin
}

// Obtener rol actual
$rol = auth()->user()->getRoleNames()->first();
```

### Uso en Blade
```blade
@role('admin')
    <p>Panel de administración</p>
@endrole

@hasanyrole('admin|teacher')
    <p>Contenido para admin o profesor</p>
@endhasanyrole
```

## Autor

Iresh Venugopal

## Licencia

MIT