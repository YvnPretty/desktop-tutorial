<?php
require_once __DIR__ . '/flash.php';
require_once __DIR__ . '/classes/VisitaRepository.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$visita = Visita::fromArray($_POST);

if ($visita->nombreCompleto === '' || $visita->personaVisitada === '' || $visita->fecha === '' || $visita->horaEntrada === '') {
    setFlash('danger', 'Todos los campos obligatorios deben completarse.');
    header('Location: create.php');
    exit;
}

$visita->horaSalida = null;
$repo = new VisitaRepository();

if ($repo->create($visita)) {
    setFlash('success', 'Visita registrada correctamente.');
} else {
    setFlash('danger', 'No se pudo registrar la visita.');
}

header('Location: index.php');
