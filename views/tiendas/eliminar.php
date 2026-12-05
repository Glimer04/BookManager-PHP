<?php
require_once '../../config/database.php';
require_once '../../models/Tienda.php';

$database = new Database();
$db = $database->getConnection();
$tiendaModel = new Tienda($db);

$id = $_GET['id'] ?? null;
if ($id) {
    $tiendaModel->delete($id);
}

header("Location: index.php");
exit;
?>
