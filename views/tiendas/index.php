<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';

$database = new Database();
$db = $database->getConnection();
$tiendaModel = new Tienda($db);
$tiendas = $tiendaModel->getAll();

include __DIR__ . '/../../includes/header.php';
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="fa-solid fa-store text-primary me-2"></i> Listado de Tiendas</h2>
        <a href="/views/tiendas/crear.php" class="btn btn-primary"><i class="fa-solid fa-plus me-1"></i> Nueva Tienda</a>
    </div>
    
    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <table class="table table-hover table-striped mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Ciudad</th>
                        <th>País</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($tiendas as $tienda): ?>
                    <tr>
                        <td class="fw-bold"><?= $tienda['id_tienda'] ?></td>
                        <td><?= htmlspecialchars($tienda['nombre_tienda']) ?></td>
                        <td><?= htmlspecialchars($tienda['ciudad']) ?></td>
                        <td><?= htmlspecialchars($tienda['pais']) ?></td>
                        <td class="text-center">
                            <a href="/views/tiendas/editar.php?id=<?= $tienda['id_tienda'] ?>" class="btn btn-warning btn-sm" title="Editar">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </a>
                            <a href="/views/tiendas/eliminar.php?id=<?= $tienda['id_tienda'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Seguro que desea eliminar esta tienda?')" title="Eliminar">
                                <i class="fa-solid fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>