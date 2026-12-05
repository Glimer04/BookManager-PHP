<?php
// Conectamos a la base de datos para contar los registros
require_once 'config/database.php';
require_once 'models/Tienda.php';
require_once 'models/Titulo.php';

$database = new Database();
$db = $database->getConnection();

$tiendaModel = new Tienda($db);
$tituloModel = new Titulo($db);

// Obtenemos todos y contamos
$totalTiendas = count($tiendaModel->getAll());
$totalTitulos = count($tituloModel->getAll());

include 'includes/header.php'; 
?>

<div class="container-fluid">
    <!-- Encabezado de bienvenida -->
    <div class="p-5 mb-4 bg-white rounded-3 shadow-sm border-start border-5 border-primary">
        <h1 class="display-5 fw-bold text-dark">Bienvenido a BookManager</h1>
        <p class="fs-4 text-muted mb-0">Sistema de Gestión de Librería - Panel de Administración</p>
    </div>

    <div class="row">
        <!-- Tarjeta Tiendas -->
        <div class="col-md-6 mb-4">
            <div class="card card-custom border-top-primary h-100">
                <div class="card-body d-flex flex-column text-center p-5">
                    <i class="fa-solid fa-store fa-4x text-primary mb-3"></i>
                    <h3 class="card-title fw-bold">Tiendas</h3>
                    <p class="text-muted">Gestiona la red de distribución nacional.</p>
                    <h2 class="display-4 fw-bold text-primary mb-4"><?= $totalTiendas ?></h2>
                    <a href="/views/tiendas/index.php" class="btn btn-primary btn-lg mt-auto">
                        <i class="fa-solid fa-arrow-right me-2"></i> Gestionar Tiendas
                    </a>
                </div>
            </div>
        </div>

        <!-- Tarjeta Títulos -->
        <div class="col-md-6 mb-4">
            <div class="card card-custom border-top-success h-100">
                <div class="card-body d-flex flex-column text-center p-5">
                    <i class="fa-solid fa-book fa-4x text-success mb-3"></i>
                    <h3 class="card-title fw-bold">Títulos</h3>
                    <p class="text-muted">Administra el inventario de libros y editoriales.</p>
                    <h2 class="display-4 fw-bold text-success mb-4"><?= $totalTitulos ?></h2>
                    <a href="/views/titulos/index.php" class="btn btn-success btn-lg mt-auto">
                        <i class="fa-solid fa-arrow-right me-2"></i> Gestionar Títulos
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>