php
<?php
require_once '../includes/auth.php';
require_once '../config/conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'];

    if ($accion === 'nuevo_producto') {
        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare("INSERT INTO productos (id_categoria, codigo, marca, modelo, precio_compra, precio_venta) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$_POST['id_categoria'], $_POST['codigo'], $_POST['marca'], $_POST['modelo'], $_POST['precio_compra'], $_POST['precio_venta']]);
            $id_producto = $pdo->lastInsertId();

            $stmtInv = $pdo->prepare("INSERT INTO inventario (id_producto, stock_actual) VALUES (?, ?)");
            $stmtInv->execute([$id_producto, $_POST['stock_actual']]);
            $pdo->commit();
        } catch (Exception $e) {
            $pdo->rollBack();
        }
    } elseif ($accion === 'nueva_reparacion') {
        $stmt = $pdo->prepare("INSERT INTO reparaciones (id_usuario, nombre_cliente, telefono, equipo_modelo, identificador_fisico, falla_reportada, costo_total, anticipo) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $_SESSION['id_usuario'],
            $_POST['nombre_cliente'],
            $_POST['telefono'],
            $_POST['equipo_modelo'],
            $_POST['identificador_fisico'],
            $_POST['falla_reportada'],
            $_POST['costo_total'],
            $_POST['anticipo']
        ]);
    } elseif ($accion === 'estado_reparacion') {
        $stmt = $pdo->prepare("UPDATE reparaciones SET estado = ? WHERE id_reparacion = ?");
        $stmt->execute([$_POST['estado'], $_POST['id_reparacion']]);
    }
}
header("Location: index.php");
exit;
?>
