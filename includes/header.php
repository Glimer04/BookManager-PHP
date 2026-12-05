<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BookManager - Dashboard</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome (Iconos) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body { background-color: #f4f6f9; }
        .sidebar { min-height: 100vh; background-color: #212529; box-shadow: 2px 0 5px rgba(0,0,0,0.1); }
        .sidebar a { color: #adb5bd; text-decoration: none; display: block; padding: 12px 20px; transition: 0.3s; border-left: 4px solid transparent; }
        .sidebar a:hover, .sidebar a.active { background-color: #343a40; color: #fff; border-left-color: #0d6efd; }
        .content { padding: 30px; width: 100%; }
        .card-custom { transition: transform 0.3s; border: none; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        .card-custom:hover { transform: translateY(-5px); box-shadow: 0 8px 15px rgba(0,0,0,0.1); }
        .border-top-primary { border-top: 4px solid #0d6efd !important; }
        .border-top-success { border-top: 4px solid #198754 !important; }
    </style>
</head>
<body>
<div class="d-flex">
    <!-- Sidebar -->
    <div class="sidebar p-3" style="width: 260px;">
        <h4 class="text-white text-center mb-4 mt-2">
            <i class="fa-solid fa-book-open text-primary me-2"></i> BookManager
        </h4>
        <hr class="text-secondary">
        <a href="/index.php"><i class="fa-solid fa-house me-3"></i> Inicio</a>
        <a href="/views/tiendas/index.php"><i class="fa-solid fa-store me-3"></i> Tiendas</a>
        <a href="/views/titulos/index.php"><i class="fa-solid fa-book me-3"></i> Títulos</a>
    </div>
    <!-- Contenido principal -->
    <div class="content">