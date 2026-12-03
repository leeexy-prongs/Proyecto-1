<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['id_usuario'])) {
    header("Location: /Celulares/index.php");
    exit;
}

function soloAdmin() {
    if ($_SESSION['nombre_rol'] !== 'Administrador') {
        header("Location: /Celulares/index.php?error=sin_permiso");
        exit;
    }
}
?>