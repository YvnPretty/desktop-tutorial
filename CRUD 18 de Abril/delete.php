<?php
session_start();
require_once __DIR__ . '/Visit.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    $_SESSION['flash'] = ['type' => 'danger', 'text' => 'ID inválido para eliminar.'];
    header('Location: index.php');
    exit;
}

$model = new Visit();
$ok = $model->delete($id);

$_SESSION['flash'] = $ok
    ? ['type' => 'success', 'text' => 'Registro eliminado correctamente.']
    : ['type' => 'danger', 'text' => 'No se pudo eliminar el registro.'];

header('Location: index.php');
