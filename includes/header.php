<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PuntoCel - Sistema POS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/Celulares/index.php">📱 PuntoCel</a>
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="#">Punto de Venta</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Inventario y Reparaciones</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Apartados (50%)</a></li>
                <?php if ($_SESSION['nombre_rol'] === 'Administrador'): ?>
                <li class="nav-item"><a class="nav-link text-warning" href="#">Reportes</a></li>
                <?php endif; ?>
            </ul>
            <span class="navbar-text text-white me-3"><?= htmlspecialchars($_SESSION['nombre']) ?> (<?= $_SESSION['nombre_rol'] ?>)</span>
            <a href="/Celulares/logout.php" class="btn btn-outline-danger btn-sm">Salir</a>
        </div>
    </div>
</nav>
<div class="container">