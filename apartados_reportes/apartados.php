<?php
require_once '../includes/auth.php';
require_once '../config/conexion.php';
include '../includes/header.php';

$error = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['crear_apartado'])) {
        $precio_total = floatval($_POST['precio_total']);
        $anticipo     = floatval($_POST['anticipo']);
        $minimo_50    = $precio_total * 0.50;

        if ($anticipo < $minimo_50) {
            $error = "El anticipo mínimo obligatorio es del 50% ($" . number_format($minimo_50, 2) . ").";
        } else {
            $saldo = $precio_total - $anticipo;
            $stmt = $pdo->prepare("INSERT INTO apartados 
                (id_usuario, nombre_cliente, telefono, producto_solicitado, precio_total, anticipo, saldo_pendiente, fecha_pedido_jueves) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([
                $_SESSION['id_usuario'],
                $_POST['nombre_cliente'],
                $_POST['telefono'],
                $_POST['producto_solicitado'],
                $precio_total,
                $anticipo,
                $saldo,
                $_POST['fecha_pedido_jueves']
            ]);
            header("Location: apartados.php?ok=1");
            exit;
        }
    } elseif (isset($_POST['liquidar'])) {
        $stmt = $pdo->prepare("UPDATE apartados SET estado = 'Liquidado', anticipo = precio_total, saldo_pendiente = 0 WHERE id_apartado = ?");
        $stmt->execute([$_POST['id_apartado']]);
        header("Location: apartados.php");
        exit;
    }
}

$proximoJueves = date('Y-m-d', strtotime('next thursday'));
$apartados = $pdo->query("SELECT * FROM apartados ORDER BY estado ASC, fecha_pedido_jueves ASC")->fetchAll();
?>

<?php if ($error): ?>
    <div class="alert alert-danger"> <?= $error ?></div>
<?php elseif (isset($_GET['ok'])): ?>
    <div class="alert alert-success"> Apartado registrado con anticipo validado (≥ 50%).</div>
<?php endif; ?>

<div class="row">
    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">Nuevo Apartado (Mín. 50%)</div>
            <div class="card-body">
                <form method="POST">
                    <input type="hidden" name="crear_apartado" value="1">
                    <div class="mb-2"><label>Nombre Cliente</label><input type="text" name="nombre_cliente" class="form-control" required></div>
                    <div class="mb-2"><label>Teléfono</label><input type="text" name="telefono" class="form-control" required></div>
                    <div class="mb-2"><label>Producto / Modelo</label><input type="text" name="producto_solicitado" class="form-control" required></div>
                    <div class="mb-2"><label>Precio Total ($)</label><input type="number" step="0.01" name="precio_total" id="precio_total" class="form-control" required oninput="calcMinimo()"></div>
                    <div class="mb-2">
                        <label>Anticipo (Mínimo 50%: <strong id="lbl_minimo">$0.00</strong>)</label>
                        <input type="number" step="0.01" name="anticipo" class="form-control" required>
                    </div>
                    <div class="mb-3"><label>Fecha Surtido (Jueves)</label><input type="date" name="fecha_pedido_jueves" class="form-control" value="<?= $proximoJueves ?>" required></div>
                    <button type="submit" class="btn btn-primary w-100">Registrar Apartado</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white">Control de Apartados y Surtido de Jueves</div>
            <div class="card-body table-responsive">
                <table class="table table-hover align-middle">
                    <thead><tr><th>Cliente</th><th>Producto</th><th>Total</th><th>Anticipo</th><th>Resta</th><th>Jueves</th><th>Acción</th></tr></thead>
                    <tbody>
                        <?php foreach ($apartados as $a): ?>
                        <tr>
                            <td><?= htmlspecialchars($a['nombre_cliente']) ?><br><small class="text-muted"><?= htmlspecialchars($a['telefono']) ?></small></td>
                            <td><?= htmlspecialchars($a['producto_solicitado']) ?></td>
                            <td>$<?= number_format($a['precio_total'], 2) ?></td>
                            <td class="text-success">$<?= number_format($a['anticipo'], 2) ?></td>
                            <td class="text-danger fw-bold">$<?= number_format($a['saldo_pendiente'], 2) ?></td>
                            <td><?= $a['fecha_pedido_jueves'] ?></td>
                            <td>
                                <?php if ($a['estado'] === 'Apartado'): ?>
                                    <form method="POST">
                                        <input type="hidden" name="liquidar" value="1">
                                        <input type="hidden" name="id_apartado" value="<?= $a['id_apartado'] ?>">
                                        <button type="submit" class="btn btn-sm btn-success">Liquidar</button>
                                    </form>
                                <?php else: ?>
                                    <span class="badge bg-secondary"><?= $a['estado'] ?></span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
function calcMinimo() {
    let total = parseFloat(document.getElementById('precio_total').value) || 0;
    document.getElementById('lbl_minimo').innerText = '$' + (total * 0.50).toFixed(2);
}
</script>
</div></body></html>