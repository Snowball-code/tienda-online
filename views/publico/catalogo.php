<?php // views/publico/catalogo.php ?>
<div class="container mt-4">
    <h3 class="mb-3"><?= htmlspecialchars($nombre_cat) ?></h3>

    <!-- Buscador -->
    <form class="row g-2 mb-4" action="index.php" method="GET">
        <input type="hidden" name="accion" value="catalogo">
        <?php if ($categoria_id > 0): ?>
            <input type="hidden" name="categoria" value="<?= $categoria_id ?>">
        <?php endif; ?>
        <div class="col-8">
            <input type="text" name="busqueda" class="form-control"
                placeholder="Buscar en <?= htmlspecialchars($nombre_cat) ?>..."
                value="<?= htmlspecialchars($busqueda) ?>">
        </div>
        <div class="col-2">
            <select name="orden" class="form-select">
                <option value="nombre_asc"  <?= ($orden??'')==='nombre_asc'  ? 'selected':'' ?>>Nombre A-Z</option>
                <option value="nombre_desc" <?= ($orden??'')==='nombre_desc' ? 'selected':'' ?>>Nombre Z-A</option>
                <option value="precio_asc"  <?= ($orden??'')==='precio_asc'  ? 'selected':'' ?>>Precio ↑</option>
                <option value="precio_desc" <?= ($orden??'')==='precio_desc' ? 'selected':'' ?>>Precio ↓</option>
            </select>
        </div>
        <div class="col-2">
            <button class="btn btn-dark w-100"><i class="bi bi-search"></i></button>
        </div>
    </form>

    <?php if (empty($articulos)): ?>
        <div class="alert alert-info">No hay productos disponibles en esta categoría.</div>
    <?php else: ?>
    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-4 g-4">
        <?php foreach ($articulos as $art):
            $precio_final = $art['precio'] * (1 - $art['descuento'] / 100);
        ?>
        <div class="col">
            <div class="card card-producto shadow-sm">
                <?php if ($art['imagen'] && file_exists($art['imagen'])): ?>
                    <img src="<?= htmlspecialchars($art['imagen']) ?>" class="card-img-top" alt="">
                <?php else: ?>
                    <div class="bg-secondary d-flex align-items-center justify-content-center" style="height:200px">
                        <i class="bi bi-image text-white" style="font-size:3rem"></i>
                    </div>
                <?php endif; ?>
                <div class="card-body d-flex flex-column">
                    <h6 class="card-title"><?= htmlspecialchars($art['nombre']) ?></h6>
                    <span class="badge bg-secondary mb-2"><?= htmlspecialchars($art['nombre_cat']) ?></span>
                    <?php if ($art['descuento'] > 0): ?>
                        <span class="precio-original"><?= number_format($art['precio'], 2) ?> €</span>
                        <span class="precio-final"><?= number_format($precio_final, 2) ?> €
                            <span class="badge bg-danger">-<?= $art['descuento'] ?>%</span>
                        </span>
                    <?php else: ?>
                        <span class="precio-final"><?= number_format($art['precio'], 2) ?> €</span>
                    <?php endif; ?>
                    <div class="mt-auto pt-2">
                        <a href="index.php?accion=detalle&codigo=<?= urlencode($art['codigo']) ?>"
                           class="btn btn-outline-dark btn-sm w-100 mb-1">Ver detalle</a>
                        <form action="controllers/carrito_controller.php" method="POST">
                            <input type="hidden" name="accion" value="agregar">
                            <input type="hidden" name="codigo" value="<?= htmlspecialchars($art['codigo']) ?>">
                            <input type="hidden" name="cantidad" value="1">
                            <button type="submit" class="btn btn-dark btn-sm w-100">
                                <i class="bi bi-cart-plus"></i> Añadir
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>
