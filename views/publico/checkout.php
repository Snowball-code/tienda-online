<?php // views/publico/checkout.php ?>
<div class="container mt-4">
    <h3><i class="bi bi-credit-card"></i> Finalizar compra</h3>
    <div class="row mt-3">
        <div class="col-md-7">

            <?php if (!empty($_SESSION['error_checkout'])): ?>
                <div class="alert alert-danger">
                    <?= $_SESSION['error_checkout'] ?>
                    <?php unset($_SESSION['error_checkout']); ?>
                </div>
            <?php endif; ?>

            <form action="../controllers/pedido_controller.php" method="POST">
                <input type="hidden" name="accion" value="confirmar">

                <?php if (!estaLogueado()): ?>
                <div class="alert alert-info">
                    <i class="bi bi-info-circle"></i>
                    Completa tus datos para continuar como invitado o
                    <a href="../controllers/auth_controller.php?accion=login_form">inicia sesión</a>
                    para guardar tu historial de pedidos.
                </div>
                <div class="card mb-3">
                    <div class="card-header"><strong><i class="bi bi-person"></i> Tus datos</strong></div>
                    <div class="card-body">
                        <div class="mb-2">
                            <label class="form-label">Nombre *</label>
                            <input type="text" name="invitado_nombre" class="form-control"
                                   value="<?= htmlspecialchars($_SESSION['invitado']['nombre'] ?? '') ?>"
                                   required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Email *</label>
                            <input type="email" name="invitado_email" class="form-control"
                                   value="<?= htmlspecialchars($_SESSION['invitado']['email'] ?? '') ?>"
                                   required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Dirección</label>
                            <input type="text" name="invitado_direccion" class="form-control"
                                   value="<?= htmlspecialchars($_SESSION['invitado']['direccion'] ?? '') ?>">
                        </div>
                    </div>
                </div>
                <?php else: ?>
                <div class="alert alert-success">
                    <i class="bi bi-person-check"></i>
                    Comprando como <strong><?= htmlspecialchars($_SESSION['usuario']['nombre']) ?></strong>
                </div>
                <?php endif; ?>

                <div class="card">
                    <div class="card-header"><strong>Resumen del pedido</strong></div>
                    <div class="card-body p-0">
                        <table class="table mb-0">
                            <thead class="table-light">
                                <tr><th>Producto</th><th>Cant.</th><th>Precio</th><th>Subtotal</th></tr>
                            </thead>
                            <tbody>
                            <?php foreach ($_SESSION['carrito'] as $item): ?>
                            <tr>
                                <td><?= htmlspecialchars($item['nombre']) ?></td>
                                <td><?= $item['cantidad'] ?></td>
                                <td><?= number_format($item['precio'], 2) ?> €</td>
                                <td><?= number_format($item['precio'] * $item['cantidad'], 2) ?> €</td>
                            </tr>
                            <?php endforeach; ?>
                            </tbody>
                            <tfoot>
                                <tr class="table-dark">
                                    <td colspan="3"><strong>TOTAL</strong></td>
                                    <td><strong><?= number_format($total, 2) ?> €</strong></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

                <div class="mt-3 p-3 bg-light rounded border">
                    <p class="mb-1"><i class="bi bi-shield-check text-success"></i>
                        Pago simulado (práctica educativa)</p>
                    <p class="text-muted small mb-0">En un proyecto real aquí iría Stripe u otro gateway.</p>
                </div>

                <div class="d-flex justify-content-between mt-4">
                    <a href="../controllers/carrito_controller.php?accion=ver"
                       class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left"></i> Volver al carrito
                    </a>
                    <button type="submit" class="btn btn-dark btn-lg">
                        <i class="bi bi-check-circle"></i> Confirmar pedido
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>