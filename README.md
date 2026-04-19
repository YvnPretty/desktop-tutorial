# Sistema CRUD de Control de Visitantes (PHP + MySQL + POO)

Proyecto web CRUD para registrar y controlar el ingreso/salida de visitantes en una institución.

## Requisitos
- PHP 8+
- MySQL / MariaDB
- Servidor local (XAMPP, Laragon, WAMP, etc.)

## Base de datos
1. Crear BD y tabla ejecutando `usuario.sql`.
2. Ajustar credenciales en `db.php` si es necesario.

## Estructura principal
- `index.php`: listado de visitas + búsqueda
- `create.php`: formulario para registrar visita
- `store.php`: guarda una nueva visita
- `edit.php`: formulario para editar/cerrar visita
- `update.php`: actualiza el registro
- `delete.php`: elimina un registro
- `Visit.php`: clase de modelo con operaciones CRUD (POO)
- `db.php`: clase de conexión a base de datos (POO)

## Reglas implementadas
- `hora_salida` inicia como `NULL` al crear.
- Estado visual:
  - 🟢 Dentro cuando `hora_salida` es `NULL`
  - 🔴 Fuera cuando `hora_salida` tiene valor
- Solo se permite registrar `hora_salida` una vez. Si ya tiene valor, el campo se bloquea.
- Confirmación JavaScript antes de eliminar.
- Mensajes flash de éxito/error usando sesión.

## Ejecución rápida
1. Coloca los archivos en tu servidor local.
2. Abre `http://localhost/desktop-tutorial/index.php`.
3. Registra, lista, edita y elimina visitas.
