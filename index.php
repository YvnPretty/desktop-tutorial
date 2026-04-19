<?php
session_start();
require_once __DIR__ . '/Visit.php';

$visitModel = new Visit();
$search = trim($_GET['q'] ?? '');
$visitas = $visitModel->all($search);
$message = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Control de Visitantes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-3 gap-2">
        <h1 class="h3 mb-0">Control de ingreso y salida de visitantes</h1>
        <a href="create.php" class="btn btn-primary">Registrar visita</a>
    </div>

    <?php if ($message): ?>
        <div class="alert alert-<?= htmlspecialchars($message['type']) ?>"><?= htmlspecialchars($message['text']) ?></div>
    <?php endif; ?>

    <form class="row g-2 mb-3" method="GET">
        <div class="col-md-10">
            <input type="text" name="q" class="form-control" placeholder="Buscar por nombre o fecha (YYYY-MM-DD)" value="<?= htmlspecialchars($search) ?>">
        </div>
        <div class="col-md-2 d-grid">
            <button class="btn btn-outline-secondary" type="submit">Buscar</button>
        </div>
    </form>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-striped table-hover mb-0">
                <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Visitado</th>
                    <th>Fecha</th>
                    <th>Entrada</th>
                    <th>Salida</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
                </thead>
                <tbody>
                <?php if (empty($visitas)): ?>
                    <tr><td colspan="8" class="text-center py-4">No hay registros.</td></tr>
                <?php else: ?>
                    <?php foreach ($visitas as $row): ?>
                        <tr>
                            <td><?= (int)$row['id'] ?></td>
                            <td><?= htmlspecialchars($row['nombre_completo']) ?></td>
                            <td><?= htmlspecialchars($row['persona_visitada']) ?></td>
                            <td><?= htmlspecialchars($row['fecha']) ?></td>
                            <td><?= htmlspecialchars($row['hora_entrada']) ?></td>
                            <td><?= $row['hora_salida'] ? htmlspecialchars($row['hora_salida']) : '-' ?></td>
                            <td>
                                <?php if ($row['hora_salida'] == null): ?>
                                    <span class="badge text-bg-success">🟢 Dentro</span>
                                <?php else: ?>
                                    <span class="badge text-bg-secondary">🔴 Fuera</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="edit.php?id=<?= (int)$row['id'] ?>" class="btn btn-sm btn-warning">Editar</a>
                                <a href="delete.php?id=<?= (int)$row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Estás seguro de eliminar este registro?');">Eliminar</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>
