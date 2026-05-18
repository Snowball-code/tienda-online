<?php // views/publico/pedido_ok.php ?>
<div class="container mt-5 text-center">
    <div class="card shadow mx-auto" style="max-width:500px">
        <div class="card-body py-5">
            <i class="bi bi-check-circle-fill text-success" style="font-size:4rem"></i>
            <h2 class="mt-3">¡Pedido confirmado!</h2>
            <?php if ($idPedido): ?>
                <p class="text-muted">Número de pedido: <strong>#<?= $idPedido ?></strong></p>
            <?php endif; ?>
            <p>Gracias por tu compra. Recibirás tu pedido en breve.</p>
            <a href="../index.php" class="btn btn-dark mt-2">
                <i class="bi bi-house"></i> Volver al inicio
            </a>
            <?php if (estaLogueado()): ?>
            <a href="../views/cliente/mis_pedidos.php" class="btn btn-outline-dark mt-2">
                <i class="bi bi-list-ul"></i> Mis pedidos
            </a>
            <?php endif; ?>
        </div>
    </div>
</div>
