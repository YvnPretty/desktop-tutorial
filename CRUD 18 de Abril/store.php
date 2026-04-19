<?php
session_start();
require_once __DIR__ . '/Visit.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$nombre = trim($_POST['nombre_completo'] ?? '');
$visitada = trim($_POST['persona_visitada'] ?? '');
$fecha = trim($_POST['fecha'] ?? '');
$entrada = trim($_POST['hora_entrada'] ?? '');

if ($nombre === '' || $visitada === '' || $fecha === '' || $entrada === '') {
    $_SESSION['flash'] = ['type' => 'danger', 'text' => 'Todos los campos obligatorios deben completarse.'];
    header('Location: create.php');
    exit;
}

$model = new Visit();
$ok = $model->create([
    'nombre_completo' => $nombre,
    'persona_visitada' => $visitada,
    'fecha' => $fecha,
    'hora_entrada' => $entrada . ':00',
]);

$_SESSION['flash'] = $ok
    ? ['type' => 'success', 'text' => 'Visita registrada correctamente.']
    : ['type' => 'danger', 'text' => 'No se pudo registrar la visita.'];

header('Location: index.php');
