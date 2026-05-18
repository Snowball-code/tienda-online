<?php
// views/cliente/detalle_pedido.php
require_once __DIR__ . '/../../config/sesion.php';
requiereLogin('/views/auth/login.php');
require_once __DIR__ . '/../../models/PedidoModel.php';

$id     = (int)($_GET['id'] ?? 0);
$pedido = PedidoModel::getPorId($id);

// Verificar que el pedido pertenece al cliente logueado
if (!$pedido || $pedido['codUsuario'] !== $_SESSION['usuario']['dni']) {
    header("Location: /views/cliente/mis_pedidos.php");
    exit;
}

$lineas   = PedidoModel::getLineas($id);
$base_url = '../../';
require __DIR__ . '/../shared/header.php';
?>

<div class="container mt-4">
    <a href="/views/cliente/mis_pedidos.php" class="btn btn-outline-secondary btn-sm mb-3">
        <i class="bi bi-arrow-left"></i> Volver a mis pedidos
    </a>

    <h3><i class="bi bi-bag-check"></i> Detalle del pedido #<?= $pedido['idPedido'] ?></h3>

    <?php
    $badges = ['warning', 'info', 'success', 'danger'];
    $badge  = $badges[$pedido['estado']] ?? 'secondary';
    $estado = PedidoModel::$estados[$pedido['estado']] ?? '?';
    ?>

    <div class="card mb-4">
        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
            <span>Pedido del <?= htmlspecialchars($pedido['fecha']) ?></span>
            <span class="badge bg-<?= $badge ?> fs-6"><?= $estado ?></span>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-6">
                    <p><strong>Nombre:</strong> <?= htmlspecialchars($pedido['nombre'] . ' ' . $pedido['apellidos']) ?></p>
                    <p><strong>Email:</strong> <?= htmlspecialchars($pedido['email']) ?></p>
                </div>
                <div class="col-md-6">
                    <p><strong>Dirección:</strong> <?= htmlspecialchars($pedido['direccion'] ?? '-') ?>, <?= htmlspecialchars($pedido['localidad'] ?? '') ?></p>
                    <p><strong>Total:</strong> <span class="precio-final"><?= number_format($pedido['total'], 2) ?> €</span></p>
                </div>
            </div>

            <table class="table table-sm">
                <thead class="table-dark">
                    <tr>
                        <th>Producto</th>
                        <th>Cantidad</th>
                        <th>Precio unit.</th>
                        <th>Subtotal</th>
                    </tr>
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
</div>

<?php require __DIR__ . '/../shared/footer.php'; ?>
