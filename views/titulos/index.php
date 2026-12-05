<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$database = new Database();
$db = $database->getConnection();
$tituloModel = new Titulo($db);

// Capturamos lo que el usuario escriba en el buscador
$buscar = $_GET['buscar'] ?? '';
$titulos = $tituloModel->getAll($buscar);

include __DIR__ . '/../../includes/header.php';
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="fa-solid fa-book text-success me-2"></i> Listado de Títulos</h2>
        <a href="/views/titulos/crear.php" class="btn btn-success"><i class="fa-solid fa-plus me-1"></i> Nuevo Título</a>
    </div>
    
    <!-- Formulario de Búsqueda -->
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body bg-light">
            <form method="GET" action="" class="d-flex">
                <input type="text" name="buscar" class="form-control me-2" placeholder="Buscar por nombre o ID de libro..." value="<?= htmlspecialchars($buscar) ?>">
                <button type="submit" class="btn btn-success"><i class="fa-solid fa-magnifying-glass me-1"></i> Buscar</button>
                <?php if($buscar): ?>
                    <a href="/views/titulos/index.php" class="btn btn-secondary ms-2">Limpiar</a>
                <?php endif; ?>
            </form>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <table class="table table-hover table-striped mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Título</th>
                        <th>Tipo</th>
                        <th>Precio</th>
                        <th>Publicador</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($titulos)): ?>
                        <tr><td colspan="6" class="text-center py-4">No se encontraron resultados para "<?= htmlspecialchars($buscar) ?>"</td></tr>
                    <?php else: ?>
                        <?php foreach ($titulos as $titulo): ?>
                        <tr>
                            <td class="fw-bold"><?= $titulo['id_titulo'] ?></td>
                            <td><?= htmlspecialchars($titulo['titulo']) ?></td>
                            <td><span class="badge bg-secondary"><?= htmlspecialchars($titulo['tipo']) ?></span></td>
                            <td>$<?= number_format($titulo['precio'], 2) ?></td>
                            <td><?= htmlspecialchars($titulo['nombre_pub'] ?? 'N/A') ?></td>
                            <td class="text-center">
                                <a href="/views/titulos/editar.php?id=<?= $titulo['id_titulo'] ?>" class="btn btn-warning btn-sm" title="Editar">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </a>
                                <a href="/views/titulos/eliminar.php?id=<?= $titulo['id_titulo'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Seguro que desea eliminar este título?')" title="Eliminar">
                                    <i class="fa-solid fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>