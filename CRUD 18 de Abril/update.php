<?php
session_start();
require_once __DIR__ . '/Visit.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$id = (int)($_POST['id'] ?? 0);
$nombre = trim($_POST['nombre_completo'] ?? '');
$visitada = trim($_POST['persona_visitada'] ?? '');
$fecha = trim($_POST['fecha'] ?? '');
$entrada = trim($_POST['hora_entrada'] ?? '');
$salida = trim($_POST['hora_salida'] ?? '');

if ($id <= 0 || $nombre === '' || $visitada === '' || $fecha === '' || $entrada === '') {
    $_SESSION['flash'] = ['type' => 'danger', 'text' => 'Datos inválidos para actualizar.'];
    header('Location: index.php');
    exit;
}

$model = new Visit();
$ok = $model->update($id, [
    'nombre_completo' => $nombre,
    'persona_visitada' => $visitada,
    'fecha' => $fecha,
    'hora_entrada' => $entrada . ':00',
    'hora_salida' => $salida === '' ? null : $salida . ':00',
]);

$_SESSION['flash'] = $ok
    ? ['type' => 'success', 'text' => 'Registro actualizado correctamente.']
    : ['type' => 'danger', 'text' => 'No se pudo actualizar el registro.'];

header('Location: index.php');
