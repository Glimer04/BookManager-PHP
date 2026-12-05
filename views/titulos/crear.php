<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$database = new Database();
$db = $database->getConnection();
$tituloModel = new Titulo($db);
$publicadores = $tituloModel->getAllPublicadores();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($_POST['precio'] < 0) {
        $error = "El precio no puede ser negativo.";
    } else {
        $tituloModel->create($_POST);
        header("Location: /views/titulos/index.php");
        exit;
    }
}

include __DIR__ . '/../../includes/header.php';
?>
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-success text-white"><h4>Crear Nuevo Título</h4></div>
                <div class="card-body">
                    <?php if (isset($error)): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
                    <form method="POST">
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label>ID Título (Ej. BU1032)</label>
                                <input type="text" class="form-control" name="id_titulo" required>
                            </div>
                            <div class="col-md-8 mb-3">
                                <label>Título del Libro</label>
                                <input type="text" class="form-control" name="titulo" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label>Tipo</label>
                                <input type="text" class="form-control" name="tipo">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Editorial / Publicador</label>
                                <select class="form-select" name="id_pub" required>
                                    <option value="">Seleccione...</option>
                                    <?php foreach ($publicadores as $pub): ?>
                                        <option value="<?= $pub['id_pub'] ?>"><?= htmlspecialchars($pub['nombre_pub']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label>Precio</label>
                                <input type="number" step="0.01" class="form-control" name="precio">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label>Fecha Publicación</label>
                                <input type="date" class="form-control" name="fecha_pub">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label>Contrato (1 o 0)</label>
                                <input type="text" class="form-control" name="contrato" maxlength="1">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label>Notas</label>
                            <textarea class="form-control" name="notas" rows="2"></textarea>
                        </div>
                        <button type="submit" class="btn btn-success">Guardar</button>
                        <a href="/views/titulos/index.php" class="btn btn-secondary">Cancelar</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>