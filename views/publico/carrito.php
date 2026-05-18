<?php // views/publico/carrito.php ?>
<div class="container mt-4">
    <h3><i class="bi bi-cart3"></i> Mi carrito</h3>

    <?php if (empty($_SESSION['carrito'])): ?>
        <div class="alert alert-info mt-3">
            Tu carrito está vacío.
            <a href="../index.php" class="alert-link">Seguir comprando</a>
        </div>
    <?php else: ?>
    <form action="carrito_controller.php" method="POST">
        <input type="hidden" name="accion" value="actualizar">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Producto</th>
                        <th>Precio</th>
                        <th>Cantidad</th>
                        <th>Subtotal</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($_SESSION['carrito'] as $codigo => $item): ?>
                <tr>
                    <td>
                        <?php if (!empty($item['imagen']) && file_exists('../' . $item['imagen'])): ?>
                            <img src="../<?= htmlspecialchars($item['imagen']) ?>" width="50" class="me-2 rounded">
                        <?php endif; ?>
                        <?= htmlspecialchars($item['nombre']) ?>
                    </td>
                    <td><?= number_format($item['precio'], 2) ?> €</td>
                    <td style="width:120px">
                        <input type="number" name="cantidad[<?= htmlspecialchars($codigo) ?>]"
                               value="<?= $item['cantidad'] ?>" min="0" max="99"
                               class="form-control form-control-sm">
                    </td>
                    <td><?= number_format($item['precio'] * $item['cantidad'], 2) ?> €</td>
                    <td>
                        <a href="carrito_controller.php?accion=eliminar&codigo=<?= urlencode($codigo) ?>"
                           class="btn btn-sm btn-outline-danger">
                            <i class="bi bi-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="3" class="text-end fw-bold">TOTAL:</td>
                        <td colspan="2" class="fw-bold precio-final"><?= number_format($total, 2) ?> €</td>
                    </tr>
                </tfoot>
            </table>
        </div>
        <div class="d-flex justify-content-between mt-2">
            <div>
                <button type="submit" class="btn btn-secondary me-2">
                    <i class="bi bi-arrow-repeat"></i> Actualizar carrito
                </button>
                <a href="carrito_controller.php?accion=vaciar" class="btn btn-outline-danger">
                    <i class="bi bi-trash"></i> Vaciar
                </a>
            </div>
            <div>
                <a href="../index.php" class="btn btn-outline-dark me-2">
                    <i class="bi bi-arrow-left"></i> Seguir comprando
                </a>
                <a href="../controllers/pedido_controller.php?accion=finalizar"
                   class="btn btn-dark">
                    <i class="bi bi-credit-card"></i> Finalizar compra
                </a>
            </div>
        </div>
    </form>
    <?php endif; ?>
</div>
