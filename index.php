<?php
require_once __DIR__ . '/flash.php';
require_once __DIR__ . '/classes/VisitaRepository.php';

$repo = new VisitaRepository();
$search = trim($_GET['search'] ?? '');
$visitas = $repo->getAll($search);
$flash = getFlash();
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Control de Visitas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-3 gap-2">
        <h1 class="h3 m-0">Registro de visitantes</h1>
        <a href="create.php" class="btn btn-primary">+ Nueva visita</a>
    </div>

    <?php if ($flash): ?>
        <div class="alert alert-<?= htmlspecialchars($flash['type']) ?> alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($flash['message']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <form method="get" class="row g-2 mb-3">
        <div class="col-12 col-md-5">
            <input type="text" name="search" class="form-control" placeholder="Buscar por nombre o fecha" value="<?= htmlspecialchars($search) ?>">
        </div>
        <div class="col-auto">
            <button class="btn btn-outline-secondary" type="submit">Buscar</button>
            <a href="index.php" class="btn btn-outline-dark">Limpiar</a>
        </div>
    </form>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-striped mb-0">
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
                <?php if (count($visitas) === 0): ?>
                    <tr>
                        <td colspan="8" class="text-center py-4">No hay visitas registradas.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($visitas as $visita): ?>
                        <tr>
                            <td><?= $visita->id ?></td>
                            <td><?= htmlspecialchars($visita->nombreCompleto) ?></td>
                            <td><?= htmlspecialchars($visita->personaVisitada) ?></td>
                            <td><?= htmlspecialchars($visita->fecha) ?></td>
                            <td><?= htmlspecialchars($visita->horaEntrada) ?></td>
                            <td><?= $visita->horaSalida ? htmlspecialchars($visita->horaSalida) : '-' ?></td>
                            <td>
                                <?php if ($visita->horaSalida === null): ?>
                                    <span class="badge text-bg-success">🟢 Dentro</span>
                                <?php else: ?>
                                    <span class="badge text-bg-secondary">🔴 Fuera</span>
                                <?php endif; ?>
                            </td>
                            <td class="d-flex gap-2">
                                <a href="edit.php?id=<?= $visita->id ?>" class="btn btn-sm btn-warning">Editar</a>
                                <form method="post" action="delete.php" onsubmit="return confirm('¿Estás seguro de eliminar este registro?');">
                                    <input type="hidden" name="id" value="<?= $visita->id ?>">
                                    <button type="submit" class="btn btn-sm btn-danger">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
