<?php
// views/admin/dashboard.php
require_once __DIR__ . '/../../config/sesion.php';
requiereAdminOEmpleado('../../controllers/auth_controller.php?accion=login_form');
require_once __DIR__ . '/../../config/conectar_bd.php';
require_once __DIR__ . '/../../models/PedidoModel.php';

$pdo = conectar();
$base_url = '../../';

// Stats rápidas
$numArticulos  = $pdo->query("SELECT COUNT(*) FROM articulos WHERE activo=1")->fetchColumn();
$numUsuarios   = $pdo->query("SELECT COUNT(*) FROM usuarios WHERE activo=1")->fetchColumn();
$numPedidos    = $pdo->query("SELECT COUNT(*) FROM pedidos WHERE estado=0")->fetchColumn();
$totalVentas   = $pdo->query("SELECT SUM(total) FROM pedidos WHERE estado!=3")->fetchColumn();

$ultimosPedidos = PedidoModel::getTodos();
$ultimosPedidos = array_slice($ultimosPedidos, 0, 5);

require __DIR__ . '/../shared/header.php';
?>
<div class="container-fluid">
    <div class="row">
        <?php require __DIR__ . '/../shared/sidebar_admin.php'; ?>
        <div class="col-md-10 py-4">
            <h3 class="mb-4">
                <i class="bi bi-speedometer2"></i> Panel de administración
                <small class="text-muted fs-6">— <?= htmlspecialchars($_SESSION['usuario']['nombre']) ?></small>
            </h3>

            <!-- Tarjetas resumen -->
            <div class="row g-3 mb-4">
                <div class="col-md-3">
                    <div class="card text-white bg-dark">
                        <div class="card-body">
                            <h5><?= $numArticulos ?></h5>
                            <p class="mb-0"><i class="bi bi-box-seam"></i> Productos activos</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-white bg-secondary">
                        <div class="card-body">
                            <h5><?= $numUsuarios ?></h5>
                            <p class="mb-0"><i class="bi bi-people"></i> Usuarios activos</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-white bg-warning text-dark">
                        <div class="card-body">
                            <h5><?= $numPedidos ?></h5>
                            <p class="mb-0"><i class="bi bi-hourglass"></i> Pedidos pendientes</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-white bg-success">
                        <div class="card-body">
                            <h5><?= number_format($totalVentas ?? 0, 2) ?> €</h5>
                            <p class="mb-0"><i class="bi bi-cash-stack"></i> Total ventas</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Últimos pedidos -->
            <h5>Últimos pedidos</h5>
            <div class="table-responsive">
                <table class="table table-sm table-hover">
                    <thead class="table-dark">
                        <tr><th>#</th><th>Cliente</th><th>Fecha</th><th>Total</th><th>Estado</th><th></th></tr>
                    </thead>
                    <tbody>
                    <?php
                    $badges = ['warning','info','success','danger'];
                    foreach ($ultimosPedidos as $p):
                        $badge = $badges[$p['estado']] ?? 'secondary';
                    ?>
                    <tr>
                        <td><?= $p['idPedido'] ?></td>
                        <td><?= htmlspecialchars($p['nombre'] . ' ' . $p['apellidos']) ?></td>
                        <td><?= $p['fecha'] ?></td>
                        <td><?= number_format($p['total'], 2) ?> €</td>
                        <td><span class="badge bg-<?= $badge ?>"><?= PedidoModel::$estados[$p['estado']] ?></span></td>
                        <td>
                            <a href="pedidos.php?accion=ver&id=<?= $p['idPedido'] ?>"
                               class="btn btn-sm btn-outline-dark">Ver</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php require __DIR__ . '/../shared/footer.php'; ?>
