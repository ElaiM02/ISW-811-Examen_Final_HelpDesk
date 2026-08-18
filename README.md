# HelpDesk

Aplicación web para registrar y administrar solicitudes de soporte técnico.
Desarrollada con Laravel 13 y MariaDB.

Examen final — ISW811, Universidad Técnica Nacional.

## Requisitos

- PHP 8.2 o superior, con las extensiones `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `curl` y `zip`
- Composer 2
- MariaDB 10.6 o superior

## Instalación

1. Clonar el repositorio e instalar dependencias:

   ```
   git clone <url-del-repositorio>
   cd ExamenFinal_HelpDesk/HelpDesk
   composer install
   ```

2. Crear la base de datos vacía en MariaDB:

   ```
   CREATE DATABASE helpdesk CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

3. Configurar el entorno:

   ```
   cp .env.example .env
   php artisan key:generate
   ```

   Editar el archivo `.env` y colocar la contraseña de MariaDB en `DB_PASSWORD`.

4. Crear las tablas y cargar las categorías iniciales:

   ```
   php artisan migrate:fresh --seed
   ```

5. Levantar el servidor:

   ```
   php artisan serve
   ```

   La aplicación queda disponible en http://127.0.0.1:8000

## Funcionalidades

- Listado de solicitudes con ID, título, categoría, estado y fecha de creación
- Registro de solicitudes con validación en el servidor
- Edición de solicitudes
- Eliminación de solicitudes
- Filtrado por categoría y por estado

## Modelo de datos

Una categoría tiene muchas solicitudes; cada solicitud pertenece a una categoría.

| Tabla | Campos |
|---|---|
| `categories` | `id`, `name`, `created_at`, `updated_at` |
| `requests` | `id`, `title`, `description`, `status`, `category_id`, `created_at`, `updated_at` |

El campo `status` acepta únicamente `pending`, `in_progress` o `resolved`.

Las categorías iniciales (Hardware, Software, Redes y Accesos) se cargan mediante
`CategorySeeder`.