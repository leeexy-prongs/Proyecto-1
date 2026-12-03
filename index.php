<?php
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>PuntoCel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<?php if (!isset($_SESSION['id_usuario'])): ?>
<body class="bg-dark d-flex align-items-center justify-content-center" style="height: 100vh;">
    <div class="card shadow p-4" style="width: 100%; max-width: 380px;">
        <h4 class="text-center mb-3">📱 PuntoCel</h4>
        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-danger py-2 text-center">Usuario o contraseña incorrectos</div>
        <?php endif; ?>
        <form action="procesar_login.php" method="POST">
            <div class="mb-3">
                <label class="form-label">Usuario</label>
                <input type="text" name="usuario" class="form-control" required autofocus>
            </div>
            <div class="mb-3">
                <label class="form-label">Contraseña</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Iniciar Sesión</button>
        </form>
    </div>
</body>
<?php else: ?>
    <?php include 'includes/header.php'; ?>
    <div class="card shadow-sm p-4">
        <h3>Bienvenido, <?= htmlspecialchars($_SESSION['nombre']) ?></h3>
        <p class="text-muted mb-0">Has iniciado sesión con el rol de <strong><?= $_SESSION['nombre_rol'] ?></strong>. Selecciona un módulo en la barra superior para comenzar.</p>
    </div>
    </div></body>
<?php endif; ?>
</html>