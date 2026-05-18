<?php
// views/admin/pedidos.php
require_once __DIR__ . '/../../config/sesion.php';
requiereAdminOEmpleado('../../controllers/auth_controller.php?accion=login_form');
require_once __DIR__ . '/../../models/PedidoModel.php';

$accion = $_GET['accion'] ?? 'listar';
$msg = '';

// Cambiar estado
if ($accion === 'estado' && isset($_GET['id'], $_GET['estado'])) {
    PedidoModel::cambiarEstado((int)$_GET['id'], (int)$_GET['estado']);
    $msg = "Estado actualizado.";
    $accion = 'listar';
}

$pedidos = PedidoModel::getTodos();

// Ver detalle
$pedido = $lineas = null;
if ($accion === 'ver' && isset($_GET['id'])) {
    $pedido = PedidoModel::getPorId((int)$_GET['id']);
    $lineas = PedidoModel::getLineas((int)$_GET['id']);
}

$base_url = '../../';
require __DIR__ . '/../shared/header.php';
?>
<div class="container-fluid">
<div class="row">
<?php require __DIR__ . '/../shared/sidebar_admin.php'; ?>
<div class="col-md-10 py-4">
    <h3><i class="bi bi-bag-check"></i> Gestión de pedidos</h3>
    <?php if ($msg): ?><div class="alert alert-success"><?= $msg ?></div><?php endif; ?>

    <?php if ($pedido): ?>
    <!-- DETALLE PEDIDO -->
    <a href="pedidos.php" class="btn btn-outline-secondary btn-sm mb-3">
        <i class="bi bi-arrow-left"></i> Volver
    </a>
    <div class="card mb-3">
        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
            <span>Pedido #<?= $pedido['idPedido'] ?> — <?= htmlspecialchars($pedido['nombre'] . ' ' . $pedido['apellidos']) ?></span>
            <?php
            $badges = ['warning','info','success','danger'];
            $badge  = $badges[$pedido['estado']] ?? 'secondary';
            ?>
            <span class="badge bg-<?= $badge ?> fs-6">
                <?= PedidoModel::$estados[$pedido['estado']] ?>
            </span>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-6">
                    <p><strong>Email:</strong> <?= htmlspecialchars($pedido['email']) ?></p>
                    <p><strong>Dirección:</strong> <?= htmlspecialchars($pedido['direccion'] . ', ' . $pedido['localidad']) ?></p>
                    <p><strong>Fecha:</strong> <?= $pedido['fecha'] ?></p>
                </div>
                <div class="col-md-6">
                    <p><strong>Total:</strong> <span class="precio-final"><?= number_format($pedido['total'], 2) ?> €</span></p>
                    <!-- Cambiar estado -->
                    <div class="d-flex gap-2 flex-wrap">
                        <?php foreach (PedidoModel::$estados as $k => $v):
                            if ($k == $pedido['estado']) continue;
                        ?>
                        <a href="pedidos.php?accion=estado&id=<?= $pedido['idPedido'] ?>&estado=<?= $k ?>"
                           class="btn btn-sm btn-outline-<?= $badges[$k] ?? 'secondary' ?>">
                            → <?= $v ?>
                        </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            <table class="table table-sm">
                <thead class="table-dark">
                    <tr><th>Producto</th><th>Cantidad</th><th>Precio unit.</th><th>Subtotal</th></tr>
                </thead>
                <tbody>
                <?php foreach ($lineas as $l): ?>
                <tr>
                    <td><?= htmlspecialchars($l['nombre_art']) ?></td>
                    <td><?= $l['cantidad'] ?></td>
                    <td><?= number_format($l['precio'], 2) ?> €</td>
                    <td><?= number_format($l['precio'] * $l['cantidad'], 2) ?> €</td>
                </tr>
                <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr class="table-dark">
                        <td colspan="3"><strong>TOTAL</strong></td>
                        <td><strong><?= number_format($pedido['total'], 2) ?> €</strong></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <?php else: ?>
    <!-- LISTADO PEDIDOS -->
    <div class="table-responsive mt-3">
        <table class="table table-hover table-sm align-middle">
            <thead class="table-dark">
                <tr><th>#</th><th>Cliente</th><th>Email</th><th>Fecha</th><th>Total</th><th>Estado</th><th></th></tr>
            </thead>
            <tbody>
            <?php
            $badges = ['warning','info','success','danger'];
            foreach ($pedidos as $p):
                $badge = $badges[$p['estado']] ?? 'secondary';
            ?>
            <tr>
                <td><?= $p['idPedido'] ?></td>
                <td><?= htmlspecialchars($p['nombre'] . ' ' . $p['apellidos']) ?></td>
                <td><?= htmlspecialchars($p['email']) ?></td>
                <td><?= $p['fecha'] ?></td>
                <td><?= number_format($p['total'], 2) ?> €</td>
                <td><span class="badge bg-<?= $badge ?>"><?= PedidoModel::$estados[$p['estado']] ?></span></td>
                <td>
                    <a href="pedidos.php?accion=ver&id=<?= $p['idPedido'] ?>"
                       class="btn btn-sm btn-outline-dark">
                        <i class="bi bi-eye"></i> Ver
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>
</div>
</div>
<?php require __DIR__ . '/../shared/footer.php'; ?>
