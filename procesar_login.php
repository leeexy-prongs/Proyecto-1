<?php
session_start();
require_once 'config/conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = trim($_POST['usuario']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT u.*, r.nombre_rol 
                           FROM usuarios u 
                           INNER JOIN roles r ON u.id_rol = r.id_rol 
                           WHERE u.usuario = :usuario LIMIT 1");
    $stmt->execute(['usuario' => $usuario]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['id_usuario'] = $user['id_usuario'];
        $_SESSION['nombre']     = $user['nombre'];
        $_SESSION['nombre_rol'] = $user['nombre_rol'];

        header("Location: index.php");
        exit;
    }
}

header("Location: index.php?error=1");
exit;
?>