<?php
require_once __DIR__ . '/flash.php';
require_once __DIR__ . '/classes/VisitaRepository.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$repo = new VisitaRepository();
$id = (int)($_POST['id'] ?? 0);
$actual = $repo->findById($id);

if (!$actual) {
    setFlash('danger', 'Registro no encontrado para actualizar.');
    header('Location: index.php');
    exit;
}

$visita = Visita::fromArray($_POST);
$visita->id = $id;

if ($visita->nombreCompleto === '' || $visita->personaVisitada === '' || $visita->fecha === '' || $visita->horaEntrada === '') {
    setFlash('danger', 'Todos los campos obligatorios deben completarse.');
    header('Location: edit.php?id=' . $id);
    exit;
}

if ($actual->horaSalida !== null) {
    $visita->horaSalida = $actual->horaSalida;
}

if ($repo->update($visita)) {
    setFlash('success', 'Registro actualizado correctamente.');
} else {
    setFlash('danger', 'No se pudo actualizar el registro.');
}

header('Location: index.php');
