# Guía de Configuración - AMTA (Medicina Tradicional Alternativa)

## Requisitos previos
- PHP 8.2+
- MySQL 5.7+
- Composer
- Node.js (para Vite)

## Instalación inicial

### 1. Clonar el repositorio
```bash
git clone <repo-url>
cd amtadev
```

### 2. Instalar dependencias PHP
```bash
composer install
```

### 3. Instalar dependencias Node.js
```bash
npm install
```

### 4. Configurar variables de entorno
Copia el archivo `.env.example` a `.env` (o créalo con la configuración):

```bash
cp .env.example .env
```

**Valores importantes en `.env`:**
```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=amta
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Generar clave de aplicación
```bash
php artisan key:generate
```

### 6. Crear base de datos
Crea manualmente la base de datos en MySQL:
```sql
CREATE DATABASE amta CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 7. Ejecutar migraciones y seeders
```bash
php artisan migrate:fresh --seed
```

Este comando:
- Crea todas las tablas necesarias
- Llena la BD con datos iniciales (roles y usuario administrador)

## Credenciales iniciales

Una vez ejecutado el seeder, podrás ingresar con:

- **Usuario:** `admin`
- **Contraseña:** `admin`
- **URL de login:** `http://amta.test/login` o `http://localhost/amtadev/login`

> Nota: las credenciales iniciales pueden modificarse desde el archivo `.env` antes de ejecutar los seeders. Las variables disponibles son:
>
> - `INITIAL_ADMIN_USER` (por defecto `admin`)
> - `INITIAL_ADMIN_PASSWORD` (por defecto `admin`) — cambia esto en producción
> - `INITIAL_ADMIN_CARGO` (por defecto `ADMINISTRADOR`)

Si quieres que el primer administrador se cree automáticamente al desplegar, asegúrate de que estas variables estén definidas en el `.env`, luego ejecuta `php artisan migrate --seed`.

### Roles disponibles en el sistema:
1. **ADMINISTRADOR** - Acceso total
2. **RESPONSABLE** - Funciones de gestión y supervisión
3. **PRESTADOR** - Prestador de servicios

## Desarrollo

### Iniciar el servidor de desarrollo
```bash
php artisan serve
```

La aplicación estará disponible en `http://127.0.0.1:8000`

### Compilar assets (CSS/JS con Vite)
```bash
npm run dev
```

Para producción:
```bash
npm run build
```

## Opciones para cambiar credenciales

### Opción 1: Cambiar contraseña después del login
Una vez dentro de la aplicación, usa la interfaz para cambiar tu contraseña.

### Opción 2: Cambiar contraseña con Artisan Tinker
```bash
php artisan tinker
```

Dentro de Tinker:
```php
$u = App\Models\Usuario_Rol::where('usuario','admin')->first();
$u->password = Hash::make('nueva_contraseña');
$u->save();
```

### Opción 3: Re-ejecutar los seeders
Edita `database/seeders/UsuarioRolSeeder.php` para cambiar la contraseña y luego:
```bash
php artisan db:seed --class=UsuarioRolSeeder
```

## Estructura de autenticación

- **Modelo de autenticación:** `App\Models\Usuario_Rol`
- **Tabla:** `usuario_rols`
- **Campo de usuario:** `usuario`
- **Campo de contraseña:** `password` (hasheado con bcrypt)

## Tablas relacionadas

- **usuarios** - Información personal del usuario
- **roles** - Definición de roles del sistema
- **usuario_rols** - Relación entre usuarios y roles (tabla authenticatable)
- **institucions** - Instituciones asociadas

## Troubleshooting

### Error: "SQLSTATE[HY000] [2002] No such file or directory"
- Verifica que MySQL esté corriendo
- Revisa la configuración de `DB_HOST` en `.env`

### Error: "No application encryption key has been specified"
- Ejecuta: `php artisan key:generate`

### Migraciones no se aplican
- Verifica permisos de la base de datos
- Intenta: `php artisan migrate:refresh --seed`

### ¿Las sesiones no persisten?
- Verifica que `SESSION_DRIVER=database` en `.env`
- Ejecuta las migraciones para crear la tabla de sesiones

## Variables de entorno (producción)
Para un ambiente de producción, cambia estos valores:
```dotenv
APP_ENV=production
APP_DEBUG=false
```

---

Para más información sobre Laravel, consulta la [documentación oficial](https://laravel.com/docs).
