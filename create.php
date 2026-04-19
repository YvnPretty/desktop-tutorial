<?php
$dateNow = date('Y-m-d');
$timeNow = date('H:i:s');
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar Visita</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <div class="card shadow-sm col-lg-8 mx-auto">
        <div class="card-body">
            <h1 class="h4 mb-3">Registrar nueva visita</h1>
            <form method="post" action="store.php">
                <div class="mb-3">
                    <label class="form-label">Nombre completo</label>
                    <input type="text" name="nombre_completo" class="form-control" required maxlength="100">
                </div>
                <div class="mb-3">
                    <label class="form-label">Persona visitada</label>
                    <input type="text" name="persona_visitada" class="form-control" required maxlength="100">
                </div>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Fecha</label>
                        <input type="date" name="fecha" class="form-control" value="<?= $dateNow ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Hora de entrada</label>
                        <input type="time" step="1" name="hora_entrada" class="form-control" value="<?= $timeNow ?>" required>
                    </div>
                </div>
                <p class="mt-2 text-muted small">La hora de salida se guarda como <strong>NULL</strong> por defecto.</p>
                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Guardar</button>
                    <a href="index.php" class="btn btn-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>
