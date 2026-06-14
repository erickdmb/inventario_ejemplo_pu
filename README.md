# Sistema de Inventario

Sistema de inventario para taller/tienda de respuestos vehiculares. Gestión de stock, costos, márgenes de ganancia, descuentos y movimientos (ingreso/venta).

## Requisitos

- PHP ^8.3
- Composer
- Node.js
- npm
- SQLite (por defecto, incluido con PHP)
- [Laravel Herd](https://herd.laravel.com/) (recomendado) o cualquier servidor web con soporte PHP

## Instalación

```bash
# 1. Instalar dependencias PHP
composer install

# 2. Crear archivo de entorno
cp .env.example .env

# 3. Generar clave de la aplicación
php artisan key:generate

# 4. Crear base de datos SQLite
touch database/database.sqlite

# 5. Ejecutar migraciones
php artisan migrate

# 6. Instalar dependencias frontend
npm install

# 7. Compilar assets
npm run build
```

## Ejecutar en desarrollo

```bash
npm run dev
```

En otro terminal:

```bash
php artisan serve
```

O abrir el proyecto desde Herd.

## Notas

- La base de datos es SQLite (no requiere configuración adicional).
- Para cambios en vivo del frontend, mantener `npm run dev` corriendo.
- El `composer.json` incluye un script `setup` que automatiza los pasos 2-8:

```bash
composer run setup
```
