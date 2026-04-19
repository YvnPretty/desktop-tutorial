# CRUD 18 de Abril

Sistema CRUD web en **PHP + MySQL + POO** para control de ingreso/salida de visitantes.

## Archivos principales
- `index.php`: listado y búsqueda.
- `create.php` / `store.php`: registro de nuevas visitas.
- `edit.php` / `update.php`: edición de datos y registro de hora de salida (solo una vez).
- `delete.php`: eliminación con confirmación.
- `Visit.php`: lógica CRUD orientada a objetos.
- `db.php`: conexión a base de datos con `mysqli`.
- `usuario.sql`: script de creación de base de datos y tabla `visitas`.

## Configuración rápida
1. Importa `usuario.sql` en MySQL.
2. Configura credenciales en `db.php`.
3. Publica esta carpeta en tu servidor local.
4. Abre `http://localhost/CRUD%2018%20de%20Abril/index.php`.

## Reglas implementadas
- `hora_salida` se guarda como `NULL` al crear.
- Estado en listado:
  - 🟢 Dentro (sin salida)
  - 🔴 Fuera (con salida)
- Si `hora_salida` ya fue registrada, no se puede volver a editar.
