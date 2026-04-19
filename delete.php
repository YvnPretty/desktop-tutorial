<?php
require_once __DIR__ . '/flash.php';
require_once __DIR__ . '/classes/VisitaRepository.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$id = (int)($_POST['id'] ?? 0);
$repo = new VisitaRepository();

if ($id > 0 && $repo->delete($id)) {
    setFlash('success', 'Registro eliminado correctamente.');
} else {
    setFlash('danger', 'No se pudo eliminar el registro.');
}

header('Location: index.php');
