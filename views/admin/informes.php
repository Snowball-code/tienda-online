<?php
// views/admin/informes.php  — SOLO ADMIN
require_once __DIR__ . '/../../config/sesion.php';
requiereRol('admin', '../../controllers/auth_controller.php?accion=login_form');
require_once __DIR__ . '/../../models/PedidoModel.php';

$ventasMes   = PedidoModel::ventasPorMes();
$masVendidos = PedidoModel::productosMasVendidos();

$base_url = '../../';
require __DIR__ . '/../shared/header.php';
?>
<div class="container-fluid">
<div class="row">
<?php require __DIR__ . '/../shared/sidebar_admin.php'; ?>
<div class="col-md-10 py-4">
    <h3><i class="bi bi-bar-chart"></i> Informes y estadísticas</h3>

    <div class="row g-4 mt-1">
        <!-- Ventas por mes -->
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header bg-dark text-white">
                    <i class="bi bi-calendar-month"></i> Ventas por mes
                </div>
                <div class="card-body p-0">
                    <table class="table table-sm mb-0">
                        <thead class="table-light">
                            <tr><th>Mes</th><th>Pedidos</th><th>Ingresos</th></tr>
                        </thead>
                        <tbody>
                        <?php if (empty($ventasMes)): ?>
                        <tr><td colspan="3" class="text-center text-muted py-3">Sin datos aún</td></tr>
                        <?php else: ?>
                        <?php foreach ($ventasMes as $v): ?>
                        <tr>
                            <td><?= htmlspecialchars($v['mes']) ?></td>
                            <td><?= $v['num_pedidos'] ?></td>
                            <td class="fw-bold"><?= number_format($v['ingresos'], 2) ?> €</td>
                        </tr>
                        <?php endforeach; ?>
                        <?php endif; ?>
                        </tbody>
                        <?php if (!empty($ventasMes)): ?>
                        <tfoot class="table-dark">
                            <tr>
                                <td><strong>TOTAL</strong></td>
                                <td><strong><?= array_sum(array_column($ventasMes, 'num_pedidos')) ?></strong></td>
                                <td><strong><?= number_format(array_sum(array_column($ventasMes, 'ingresos')), 2) ?> €</strong></td>
                            </tr>
                        </tfoot>
                        <?php endif; ?>
                    </table>
                </div>
            </div>
        </div>

        <!-- Productos más vendidos -->
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header bg-dark text-white">
                    <i class="bi bi-trophy"></i> Productos más vendidos
                </div>
                <div class="card-body p-0">
                    <table class="table table-sm mb-0">
                        <thead class="table-light">
                            <tr><th>#</th><th>Producto</th><th>Unidades</th><th>Ingresos</th></tr>
                        </thead>
                        <tbody>
                        <?php if (empty($masVendidos)): ?>
                        <tr><td colspan="4" class="text-center text-muted py-3">Sin datos aún</td></tr>
                        <?php else: ?>
                        <?php foreach ($masVendidos as $i => $p): ?>
                        <tr>
                            <td>
                                <?php if ($i === 0): ?>
                                    <i class="bi bi-trophy-fill text-warning"></i>
                                <?php elseif ($i === 1): ?>
                                    <i class="bi bi-trophy-fill text-secondary"></i>
                                <?php elseif ($i === 2): ?>
                                    <i class="bi bi-trophy-fill text-danger"></i>
                                <?php else: ?>
                                    <?= $i + 1 ?>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($p['nombre']) ?></td>
                            <td><?= $p['total_vendido'] ?></td>
                            <td><?= number_format($p['ingresos'], 2) ?> €</td>
                        </tr>
                        <?php endforeach; ?>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
</div>
<?php require __DIR__ . '/../shared/footer.php'; ?>
