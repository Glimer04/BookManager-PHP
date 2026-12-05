<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$database = new Database();
$db = $database->getConnection();
$tituloModel = new Titulo($db);

$id = $_GET['id'] ?? null;
if (!$id) { header("Location: /views/titulos/index.php"); exit; }
$titulo = $tituloModel->getById($id);
$publicadores = $tituloModel->getAllPublicadores();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tituloModel->update($id, $_POST);
    header("Location: /views/titulos/index.php");
    exit;
}

include __DIR__ . '/../../includes/header.php';
?>
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-warning text-dark"><h4>Editar Título</h4></div>
                <div class="card-body">
                    <form method="POST">
                        <div class="mb-3">
                            <label>Título del Libro</label>
                            <input type="text" class="form-control" name="titulo" value="<?= htmlspecialchars($titulo['titulo']) ?>" required>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label>Tipo</label>
                                <input type="text" class="form-control" name="tipo" value="<?= htmlspecialchars($titulo['tipo']) ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Editorial / Publicador</label>
                                <select class="form-select" name="id_pub" required>
                                    <?php foreach ($publicadores as $pub): ?>
                                        <option value="<?= $pub['id_pub'] ?>" <?= ($pub['id_pub'] == $titulo['id_pub']) ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($pub['nombre_pub']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label>Precio</label>
                                <input type="number" step="0.01" class="form-control" name="precio" value="<?= $titulo['precio'] ?>">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label>Fecha Publicación</label>
                                <input type="date" class="form-control" name="fecha_pub" value="<?= date('Y-m-d', strtotime($titulo['fecha_pub'])) ?>">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label>Contrato</label>
                                <input type="text" class="form-control" name="contrato" value="<?= htmlspecialchars($titulo['contrato']) ?>" maxlength="1">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label>Notas</label>
                            <textarea class="form-control" name="notas" rows="2"><?= htmlspecialchars($titulo['notas']) ?></textarea>
                        </div>
                        <button type="submit" class="btn btn-warning">Actualizar</button>
                        <a href="/views/titulos/index.php" class="btn btn-secondary">Cancelar</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>