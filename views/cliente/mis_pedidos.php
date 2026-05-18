<?php
// views/cliente/mis_pedidos.php
require_once __DIR__ . '/../../config/sesion.php';
requiereLogin('../../controllers/auth_controller.php?accion=login_form');
require_once __DIR__ . '/../../models/PedidoModel.php';

$pedidos = PedidoModel::getPorUsuario($_SESSION['usuario']['dni']);
$base_url = '../../';
require __DIR__ . '/../shared/header.php';
?>
<div class="container mt-4">
    <h3><i class="bi bi-list-ul"></i> Mis pedidos</h3>
    <?php if (empty($pedidos)): ?>
        <div class="alert alert-info mt-3">Aún no tienes pedidos.</div>
    <?php else: ?>
    <div class="table-responsive mt-3">
        <table class="table table-hover">
            <thead class="table-dark">
                <tr>
                    <th>#</th><th>Fecha</th><th>Total</th><th>Estado</th><th></th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($pedidos as $p): ?>
            <tr>
                <td><?= $p['idPedido'] ?></td>
                <td><?= htmlspecialchars($p['fecha']) ?></td>
                <td><?= number_format($p['total'], 2) ?> €</td>
                <td>
                    <?php
                    $badges = ['warning','info','success','danger'];
                    $estado = PedidoModel::$estados[$p['estado']] ?? '?';
                    $badge  = $badges[$p['estado']] ?? 'secondary';
                    ?>
                    <span class="badge bg-<?= $badge ?>"><?= $estado ?></span>
                </td>
                <td>
                    <a href="/views/cliente/detalle_pedido.php?id=<?= $p['idPedido'] ?>"
                        class="btn btn-sm btn-outline-dark">Ver detalle</a>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>
<?php require __DIR__ . '/../shared/footer.php'; ?>
