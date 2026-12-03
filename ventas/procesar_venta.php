<?php
require_once '../includes/auth.php';
require_once '../config/conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_producto = intval($_POST['id_producto']);
    $cantidad    = intval($_POST['cantidad']);
    $id_usuario  = $_SESSION['id_usuario'];

    $pdo->beginTransaction();
    try {
        $stmt = $pdo->prepare("SELECT p.precio_venta, i.stock_actual 
                               FROM productos p 
                               INNER JOIN inventario i ON p.id_producto = i.id_producto 
                               WHERE p.id_producto = ? FOR UPDATE");
        $stmt->execute([$id_producto]);
        $prod = $stmt->fetch();

        if (!$prod || $prod['stock_actual'] < $cantidad) {
            throw new Exception("Stock insuficiente");
        }

        $total = $prod['precio_venta'] * $cantidad;

        $pdo->prepare("INSERT INTO ventas (id_usuario, total_venta) VALUES (?, ?)")->execute([$id_usuario, $total]);
        $id_venta = $pdo->lastInsertId();

        $pdo->prepare("INSERT INTO detalle_ventas (id_venta, id_producto, cantidad, precio_unitario) VALUES (?, ?, ?, ?)")
            ->execute([$id_venta, $id_producto, $cantidad, $prod['precio_venta']]);

        $pdo->prepare("UPDATE inventario SET stock_actual = stock_actual - ? WHERE id_producto = ?")
            ->execute([$cantidad, $id_producto]);

        $pdo->commit();
        header("Location: pos.php?ok=" . $id_venta);
        exit;
    } catch (Exception $e) {
        $pdo->rollBack();
        header("Location: pos.php?error=1");
        exit;
    }
}
?>