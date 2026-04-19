<?php
require_once __DIR__ . '/flash.php';
require_once __DIR__ . '/classes/VisitaRepository.php';

$id = (int)($_GET['id'] ?? 0);
$repo = new VisitaRepository();
$visita = $repo->findById($id);

if (!$visita) {
    setFlash('danger', 'Registro no encontrado.');
    header('Location: index.php');
    exit;
}
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Visita</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <div class="card shadow-sm col-lg-8 mx-auto">
        <div class="card-body">
            <h1 class="h4 mb-3">Editar visita #<?= $visita->id ?></h1>
            <form method="post" action="update.php">
                <input type="hidden" name="id" value="<?= $visita->id ?>">
                <div class="mb-3">
                    <label class="form-label">Nombre completo</label>
                    <input type="text" name="nombre_completo" class="form-control" required maxlength="100" value="<?= htmlspecialchars($visita->nombreCompleto) ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Persona visitada</label>
                    <input type="text" name="persona_visitada" class="form-control" required maxlength="100" value="<?= htmlspecialchars($visita->personaVisitada) ?>">
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <label class="form-label">Fecha</label>
                        <input type="date" name="fecha" class="form-control" required value="<?= htmlspecialchars($visita->fecha) ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Hora entrada</label>
                        <input type="time" step="1" name="hora_entrada" class="form-control" required value="<?= htmlspecialchars($visita->horaEntrada) ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Hora salida</label>
                        <input type="time" step="1" name="hora_salida" class="form-control" value="<?= htmlspecialchars((string)$visita->horaSalida) ?>" <?= $visita->horaSalida !== null ? 'disabled' : '' ?>>
                    </div>
                </div>

                <?php if ($visita->horaSalida !== null): ?>
                    <div class="alert alert-info py-2">La hora de salida ya fue registrada y no se puede volver a editar.</div>
                <?php endif; ?>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Actualizar</button>
                    <a href="index.php" class="btn btn-secondary">Volver</a>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>
