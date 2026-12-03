php
<?php
require_once '../includes/auth.php';
require_once '../config/conexion.php';
include '../includes/header.php';

$categorias = $pdo->query("SELECT * FROM categorias")->fetchAll();
$productos = $pdo->query("SELECT p.*, c.nombre AS categoria, i.stock_actual, i.stock_minimo 
                          FROM productos p 
                          INNER JOIN categorias c ON p.id_categoria = c.id_categoria
                          INNER JOIN inventario i ON p.id_producto = i.id_producto
                          WHERE p.activo = 1 ORDER BY p.id_producto DESC")->fetchAll();

$reparaciones = $pdo->query("SELECT * FROM reparaciones ORDER BY FIELD(estado, 'En proceso', 'Listo', 'Entregado'), id_reparacion DESC")->fetchAll();
?>

<div class="row">
    <div class="col-md-4">
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-primary text-white">Nuevo Producto (Inventario)</div>
            <div class="card-body">
                <form action="guardar.php" method="POST">
                    <input type="hidden" name="accion" value="nuevo_producto">
                    <div class="mb-2">
                        <label>Categoría</label>
                        <select name="id_categoria" class="form-select" required>
                            <?php foreach ($categorias as $cat): ?>
                                <option value="<?= $cat['id_categoria'] ?>"><?= $cat['nombre'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-2"><label>Código</label><input type="text" name="codigo" class="form-control" required></div>
                    <div class="mb-2"><label>Marca</label><input type="text" name="marca" class="form-control" required></div>
                    <div class="mb-2"><label>Modelo</label><input type="text" name="modelo" class="form-control" required></div>
                    <div class="mb-2"><label>Precio Compra</label><input type="number" step="0.01" name="precio_compra" class="form-control" required></div>
                    <div class="mb-2"><label>Precio Venta</label><input type="number" step="0.01" name="precio_venta" class="form-control" required></div>
                    <div class="mb-3"><label>Stock Inicial</label><input type="number" name="stock_actual" class="form-control" value="1" min="0" required></div>
                    <button type="submit" class="btn btn-primary w-100">Guardar en Inventario</button>
                </form>
            </div>
        </div>

        <div class="card shadow-sm mb-4">
            <div class="card-header bg-info text-dark fw-bold">Nueva Reparación de Equipo</div>
            <div class="card-body">
                <form action="guardar.php" method="POST">
                    <input type="hidden" name="accion" value="nueva_reparacion">
                    <div class="mb-2"><label>Nombre del Cliente</label><input type="text" name="nombre_cliente" class="form-control" required></div>
                    <div class="mb-2"><label>Teléfono</label><input type="text" name="telefono" class="form-control" required></div>
                    <div class="mb-2"><label>Marca y Modelo</label><input type="text" name="equipo_modelo" class="form-control" placeholder="Ej. Moto G54 Azul" required></div>
                    <div class="mb-2"><label>Seña Física / IMEI (Opcional)</label><input type="text" name="identificador_fisico" class="form-control" placeholder="Ej. Funda negra, tapa estrellada" required></div>
                    <div class="mb-2"><label>Falla Reportada</label><input type="text" name="falla_reportada" class="form-control" required></div>
                    <div class="mb-2"><label>Costo Reparación ($)</label><input type="number" step="0.01" name="costo_total" class="form-control" required></div>
                    <div class="mb-3"><label>Anticipo ($)</label><input type="number" step="0.01" name="anticipo" class="form-control" value="0" required></div>
                    <button type="submit" class="btn btn-info w-100 fw-bold">Registrar Equipo</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-dark text-white">Equipos en Reparación</div>
            <div class="card-body table-responsive">
                <table class="table table-sm table-hover align-middle">
                    <thead><tr><th>Cliente</th><th>Equipo / Identificador</th><th>Falla</th><th>Resta</th><th>Estado</th></tr></thead>
                    <tbody>
                        <?php foreach ($reparaciones as $r): 
                            $resta = $r['costo_total'] - $r['anticipo']; ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($r['nombre_cliente']) ?></strong><br><small><?= htmlspecialchars($r['telefono']) ?></small></td>
                            <td><?= htmlspecialchars($r['equipo_modelo']) ?><br><small class="text-muted"><?= htmlspecialchars($r['identificador_fisico']) ?></small></td>
                            <td><?= htmlspecialchars($r['falla_reportada']) ?></td>
                            <td>$<?= number_format($resta, 2) ?></td>
                            <td>
                                <form action="guardar.php" method="POST">
                                    <input type="hidden" name="accion" value="estado_reparacion">
                                    <input type="hidden" name="id_reparacion" value="<?= $r['id_reparacion'] ?>">
                                    <select name="estado" class="form-select form-select-sm" onchange="this.form.submit()">
                                        <?php foreach (['En proceso', 'Listo', 'Entregado'] as $est): ?>
                                            <option value="<?= $est ?>" <?= $r['estado'] === $est ? 'selected' : '' ?>><?= $est ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white">Inventario de Productos (<?= count($productos) ?>)</div>
            <div class="card-body table-responsive">
                <table class="table table-hover align-middle">
                    <thead><tr><th>Código</th><th>Categoría</th><th>Producto</th><th>Compra</th><th>Venta</th><th>Stock</th></tr></thead>
                    <tbody>
                        <?php foreach ($productos as $p): 
                            $bajo = $p['stock_actual'] <= $p['stock_minimo']; ?>
                        <tr class="<?= $bajo ? 'table-danger' : '' ?>">
                            <td><?= htmlspecialchars($p['codigo']) ?></td>
                            <td><?= htmlspecialchars($p['categoria']) ?></td>
                            <td><?= htmlspecialchars($p['marca'] . ' ' . $p['modelo']) ?></td>
                            <td>$<?= number_format($p['precio_compra'], 2) ?></td>
                            <td>$<?= number_format($p['precio_venta'], 2) ?></td>
                            <td>
                                <strong><?= $p['stock_actual'] ?></strong>
                                <?php if ($bajo): ?><span class="badge bg-danger ms-1">Bajo</span><?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</div></body></html>