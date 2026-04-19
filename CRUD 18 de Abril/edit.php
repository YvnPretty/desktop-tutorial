<?php
session_start();
require_once __DIR__ . '/Visit.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$model = new Visit();
$visita = $model->find($id);

if (!$visita) {
    $_SESSION['flash'] = ['type' => 'danger', 'text' => 'Registro no encontrado.'];
    header('Location: index.php');
    exit;
}

$salidaEditable = $visita['hora_salida'] === null;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar visita</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <h1 class="h3 mb-3">Editar visita #<?= (int)$visita['id'] ?></h1>

    <div class="card shadow-sm">
        <div class="card-body">
            <?php if (!$salidaEditable): ?>
                <div class="alert alert-info">La hora de salida ya fue registrada y no se puede modificar.</div>
            <?php endif; ?>

            <form method="POST" action="update.php" class="row g-3">
                <input type="hidden" name="id" value="<?= (int)$visita['id'] ?>">

                <div class="col-md-6">
                    <label class="form-label">Nombre completo</label>
                    <input type="text" name="nombre_completo" maxlength="100" class="form-control" value="<?= htmlspecialchars($visita['nombre_completo']) ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Persona visitada</label>
                    <input type="text" name="persona_visitada" maxlength="100" class="form-control" value="<?= htmlspecialchars($visita['persona_visitada']) ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Fecha</label>
                    <input type="date" name="fecha" class="form-control" value="<?= htmlspecialchars($visita['fecha']) ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Hora de entrada</label>
                    <input type="time" name="hora_entrada" class="form-control" value="<?= substr((string)$visita['hora_entrada'], 0, 5) ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Hora de salida</label>
                    <input type="time" name="hora_salida" class="form-control" <?= $salidaEditable ? '' : 'disabled' ?>>
                </div>

                <div class="col-12 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Actualizar</button>
                    <a href="index.php" class="btn btn-secondary">Volver</a>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>
