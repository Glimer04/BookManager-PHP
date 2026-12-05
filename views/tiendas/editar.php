<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';

$database = new Database();
$db = $database->getConnection();
$tiendaModel = new Tienda($db);

$id = $_GET['id'] ?? null;
if (!$id) { 
    header("Location: /views/tiendas/index.php"); 
    exit; 
}

$tienda = $tiendaModel->getById($id);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validación: El Nombre no puede estar vacío
    if (empty(trim($_POST['nombre_tienda']))) {
        $error = "El nombre de la tienda no puede estar vacío.";
    } else {
        $tiendaModel->update($id, $_POST);
        header("Location: /views/tiendas/index.php");
        exit;
    }
}

include __DIR__ . '/../../includes/header.php';
?>
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-warning text-dark"><h4>Editar Tienda</h4></div>
                <div class="card-body">
                    <?php if (isset($error)): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
                    <form method="POST">
                        <div class="mb-3">
                            <label>Nombre</label>
                            <input type="text" class="form-control" name="nombre_tienda" value="<?= htmlspecialchars($tienda['nombre_tienda']) ?>" required>
                        </div>
                        <div class="mb-3">
                            <label>Dirección</label>
                            <input type="text" class="form-control" name="direcc_tienda" value="<?= htmlspecialchars($tienda['direcc_tienda']) ?>">
                        </div>
                        <div class="row">
                            <div class="col-md-4 mb-3"><label>Ciudad</label><input type="text" class="form-control" name="ciudad" value="<?= htmlspecialchars($tienda['ciudad']) ?>"></div>
                            <div class="col-md-4 mb-3"><label>Estado</label><input type="text" class="form-control" name="estado" value="<?= htmlspecialchars($tienda['estado']) ?>"></div>
                            <div class="col-md-4 mb-3"><label>País</label><input type="text" class="form-control" name="pais" value="<?= htmlspecialchars($tienda['pais']) ?>"></div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3"><label>Código Postal</label><input type="text" class="form-control" name="cod_postal" value="<?= htmlspecialchars($tienda['cod_postal']) ?>"></div>
                            <div class="col-md-6 mb-3"><label>Términos</label><input type="text" class="form-control" name="terminos" value="<?= htmlspecialchars($tienda['terminos']) ?>"></div>
                        </div>
                        <button type="submit" class="btn btn-warning">Actualizar</button>
                        <a href="/views/tiendas/index.php" class="btn btn-secondary">Cancelar</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>