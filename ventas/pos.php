<?php
require_once '../includes/auth.php';
require_once '../config/conexion.php';
include '../includes/header.php';

$productos = $pdo->query("SELECT p.*, c.nombre AS categoria, i.stock_actual 
                          FROM productos p 
                          INNER JOIN inventario i ON p.id_producto = i.id_producto 
                          INNER JOIN categorias c ON p.id_categoria = c.id_categoria
                          WHERE p.activo = 1 AND i.stock_actual > 0
                          ORDER BY c.nombre, p.marca")->fetchAll();

$ultimasVentas = $pdo->query("SELECT v.*, u.nombre AS vendedor 
                              FROM ventas v 
                              INNER JOIN usuarios u ON v.id_usuario = u.id_usuario 
                              ORDER BY v.id_venta DESC LIMIT 8")->fetchAll();
?>

<?php if (isset($_GET['ok'])): ?>
    <div class="alert alert-success">✅ Venta #<?= intval($_GET['ok']) ?> registrada y stock descontado en inventario.</div>
<?php elseif (isset($_GET['error'])): ?>
    <div class="alert alert-danger">⚠️ No hay suficiente stock para completar esa venta.</div>
<?php endif; ?>

<div class="row">
    <div class="col-md-5">
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-success text-white fw-bold">Cobrar Producto</div>
            <div class="card-body">
                <form action="procesar_venta.php" method="POST">
                    <div class="mb-3">
                        <label class="form-label">Buscar / Seleccionar Producto</label>
                        <select name="id_producto" class="form-select" required>
                            <?php foreach ($productos as $p): ?>
                                <option value="<?= $p['id_producto'] ?>">
                                    [<?= $p['codigo'] ?>] <?= $p['marca'] . ' ' . $p['modelo'] ?> — $<?= number_format($p['precio_venta'], 2) ?> (Stock: <?= $p['stock_actual'] ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Cantidad</label>
                        <input type="number" name="cantidad" class="form-control" value="1" min="1" required>
                    </div>
                    <button type="submit" class="btn btn-success w-100 fw-bold">Registrar Venta</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-7">
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white">Últimas Ventas Realizadas</div>
            <div class="card-body table-responsive">
                <table class="table table-striped table-sm">
                    <thead><tr><th>Ticket #</th><th>Fecha y Hora</th><th>Atendió</th><th>Total</th></tr></thead>
                    <tbody>
                        <?php foreach ($ultimasVentas as $v): ?>
                        <tr>
                            <td><strong>#<?= $v['id_venta'] ?></strong></td>
                            <td><?= $v['fecha_venta'] ?></td>
                            <td><?= htmlspecialchars($v['vendedor']) ?></td>
                            <td class="text-success fw-bold">$<?= number_format($v['total_venta'], 2) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</div></body></html>