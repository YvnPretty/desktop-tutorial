# CRUD de Control de Visitas (PHP + MySQL + POO)

Sistema web CRUD para registrar el ingreso y salida de visitantes en una institución.

## Tecnologías
- PHP (Programación Orientada a Objetos)
- MySQL / MariaDB
- Bootstrap 5

## Estructura principal
- `index.php`: listado, búsqueda y estado (Dentro/Fuera).
- `create.php`: formulario de registro.
- `store.php`: guarda nueva visita.
- `edit.php`: formulario de edición.
- `update.php`: actualiza datos y salida (solo si está en `NULL`).
- `delete.php`: elimina registros con confirmación.
- `db.php`: clase de conexión a base de datos.
- `classes/Visita.php`: entidad del dominio.
- `classes/VisitaRepository.php`: acceso a datos (CRUD).
- `flash.php`: mensajes temporales de éxito/error por sesión.
- `visitas.sql`: script de creación de tabla.

## Configuración rápida
1. Crea la base de datos y tabla:
   ```sql
   SOURCE visitas.sql;
   ```
2. Ajusta credenciales en `db.php` si hace falta.
3. Levanta tu servidor local (XAMPP, WAMP, Laragon o `php -S localhost:8000`).
4. Abre `index.php`.

## Regla de negocio incluida
La `hora_salida` solo se puede registrar una vez:
- Si ya tiene valor, el sistema la bloquea en interfaz y backend.

