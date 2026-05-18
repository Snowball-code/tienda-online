<?php // views/publico/detalle_articulo.php
$precio_final = $articulo['precio'] * (1 - $articulo['descuento'] / 100);
?>
<div class="container mt-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php">Inicio</a></li>
            <li class="breadcrumb-item">
                <a href="index.php?accion=catalogo&categoria=<?= $articulo['categoria'] ?>">
                    <?= htmlspecialchars($articulo['nombre_cat']) ?>
                </a>
            </li>
            <li class="breadcrumb-item active"><?= htmlspecialchars($articulo['nombre']) ?></li>
        </ol>
    </nav>

    <div class="row">
        <div class="col-md-5">
            <?php if ($articulo['imagen'] && file_exists($articulo['imagen'])): ?>
                <img src="<?= htmlspecialchars($articulo['imagen']) ?>" class="img-fluid rounded shadow">
            <?php else: ?>
                <div class="bg-secondary rounded d-flex align-items-center justify-content-center" style="height:350px">
                    <i class="bi bi-image text-white" style="font-size:5rem"></i>
                </div>
            <?php endif; ?>
        </div>
        <div class="col-md-7">
            <h2><?= htmlspecialchars($articulo['nombre']) ?></h2>
            <span class="badge bg-secondary mb-3"><?= htmlspecialchars($articulo['nombre_cat']) ?></span>
            <p class="text-muted"><?= htmlspecialchars($articulo['descripcion'] ?? '') ?></p>
            <hr>
            <?php if ($articulo['descuento'] > 0): ?>
                <p class="precio-original fs-5"><?= number_format($articulo['precio'], 2) ?> €</p>
                <p class="precio-final fs-3"><?= number_format($precio_final, 2) ?> €
                    <span class="badge bg-danger">-<?= $articulo['descuento'] ?>%</span>
                </p>
            <?php else: ?>
                <p class="precio-final fs-3"><?= number_format($articulo['precio'], 2) ?> €</p>
            <?php endif; ?>

            <form action="controllers/carrito_controller.php" method="POST" class="d-flex gap-2 align-items-center mt-3">
                <input type="hidden" name="accion" value="agregar">
                <input type="hidden" name="codigo" value="<?= htmlspecialchars($articulo['codigo']) ?>">
                <input type="number" name="cantidad" value="1" min="1" max="99"
                       class="form-control" style="width:90px">
                <button type="submit" class="btn btn-dark btn-lg">
                    <i class="bi bi-cart-plus"></i> Añadir al carrito
                </button>
            </form>
        </div>
    </div>
</div>
