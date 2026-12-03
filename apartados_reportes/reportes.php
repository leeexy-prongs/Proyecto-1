<?php
require_once '../includes/auth.php';
soloAdmin();
require_once '../config/conexion.php';
include '../includes/header.php';

$inicio = $_GET['inicio'] ?? date('Y-m-01');
$fin    = $_GET['fin'] ?? date('Y-m-d');

$stmt = $pdo->prepare("SELECT v.id_venta, v.fecha_venta, p.marca, p.modelo, dv.cantidad, 
                              dv.precio_unitario, p.precio_compra,
                              (dv.cantidad * dv.precio_unitario) AS subtotal_venta,
                              (dv.cantidad * (dv.precio_unitario - p.precio_compra)) AS ganancia
                       FROM detalle_ventas dv
                       INNER JOIN ventas v ON dv.id_venta = v.id_venta
                       INNER JOIN productos p ON dv.id_producto = p.id_producto
                       WHERE DATE(v.fecha_venta) BETWEEN ? AND ?
                       ORDER BY v.fecha_venta DESC");
$stmt->execute([$inicio, $fin]);
$registros = $stmt->fetchAll();

$totalVendido = array_sum(array_column($registros, 'subtotal_venta'));
$gananciaNeta = array_sum(array_column($registros, 'ganancia'));
?>

<div class="card shadow-sm mb-4">
    <div class="card-header bg-dark text-white">Reporte Financiero (Administrador)</div>
    <div class="card-body">
        <form method="GET" class="row g-3 align-items-end mb-4">
            <div class="col-md-4"><label>Fecha Inicial</label><input type="date" name="inicio" value="<?= $inicio ?>" class="form-control"></div>
            <div class="col-md-4"><label>Fecha Final</label><input type="date" name="fin" value="<?= $fin ?>" class="form-control"></div>
            <div class="col-md-4"><button type="submit" class="btn btn-warning w-100 fw-bold">Filtrar Reporte</button></div>
        </form>

        <div class="row text-center mb-4">
            <div class="col-md-6">
                <div class="p-3 bg-primary text-white rounded">
                    <h6>Total Vendido</h6>
                    <h3>$<?= number_format($totalVendido, 2) ?></h3>
                </div>
            </div>
            <div class="col-md-6">
                <div class="p-3 bg-success text-white rounded">
                    <h6>Ganancia Neta</h6>
                    <h3>$<?= number_format($gananciaNeta, 2) ?></h3>
                </div>
            </div>
        </div>

        <table class="table table-striped">
            <thead><tr><th>Venta #</th><th>Fecha</th><th>Producto</th><th>Cant.</th><th>Vendido</th><th>Ganancia</th></tr></thead>
            <tbody>
                <?php foreach ($registros as $r): ?>
                <tr>
                    <td>#<?= $r['id_venta'] ?></td>
                    <td><?= $r['fecha_venta'] ?></td>
                    <td><?= htmlspecialchars($r['marca'] . ' ' . $r['modelo']) ?></td>
                    <td><?= $r['cantidad'] ?></td>
                    <td>$<?= number_format($r['subtotal_venta'], 2) ?></td>
                    <td class="text-success fw-bold">$<?= number_format($r['ganancia'], 2) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
</div></body></html>