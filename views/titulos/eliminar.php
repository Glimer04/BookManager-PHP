<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$database = new Database();
$db = $database->getConnection();
$tituloModel = new Titulo($db);

$id = $_GET['id'] ?? null;
if ($id) {
    $tituloModel->delete($id);
}

header("Location: /views/titulos/index.php");
exit;
?>