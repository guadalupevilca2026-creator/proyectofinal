# Ventas Pro — Laravel 12 + MySQL

Sistema de ventas conectado al esquema original `ventas_pro` del archivo `ventas_pro.sql`. Mantiene las seis tablas y sus nombres/campos: `usuarios`, `categorias`, `clientes`, `productos`, `ventas` y `detalle_ventas`.

## Requisitos
- PHP 8.2 o superior, Composer 2 y extensiones requeridas por Laravel 12.
- MySQL 8 o MariaDB 10.4+.

## Instalación con la base original (recomendado)
1. En phpMyAdmin crea la base `ventas_pro` con cotejamiento `utf8mb4_unicode_ci`.
2. Importa el archivo original `ventas_pro.sql` en esa base.
3. Abre esta carpeta en VS Code y ejecuta `composer install`.
4. Copia `.env.example` a `.env` y configura `DB_DATABASE=ventas_pro`, `DB_USERNAME` y `DB_PASSWORD` según tu MySQL.
5. Ejecuta `php artisan key:generate`.
6. Ejecuta `php artisan migrate` (las migraciones detectan las seis tablas ya importadas y no las duplican).
7. Ejecuta `php artisan db:seed` para establecer la contraseña inicial del administrador.
8. Ejecuta `php artisan serve` y abre `http://127.0.0.1:8000`.

**No ejecutes `migrate:fresh` sobre tu base con información**, porque elimina las tablas. El comando `db:seed` solo cambia la contraseña del usuario `admin`; no borra ni reemplaza clientes, productos o ventas.

## Acceso
- Usuario: `admin`
- Contraseña: `Admin12345` (se establece al ejecutar `php artisan db:seed`).

## Módulos
- Login con usuario y contraseña de la tabla `usuarios`.
- Panel con resumen de clientes, productos, ventas e ingresos del mes.
- CRUD de clientes y productos, incluyendo código y categoría.
- Registro de ventas con varios productos, cálculo de importes y actualización transaccional del stock.
- Historial de ventas.

## Compatibilidad de datos
Los modelos usan las columnas originales (`creado_en`, `usuario_id`, `precio`, `subtotal`, `fecha`) y desactivan los timestamps automáticos donde la base no tiene `created_at`/`updated_at`.
