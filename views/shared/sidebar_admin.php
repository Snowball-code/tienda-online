<?php // views/shared/sidebar_admin.php
$esAdmin = esRol('admin');
$actual  = basename($_SERVER['PHP_SELF']);
?>
<div class="col-md-2 px-0 sidebar">
    <ul class="nav flex-column pt-3">
        <li class="nav-item">
            <a class="nav-link <?= $actual=='dashboard.php'?'active':'' ?>"
               href="dashboard.php">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= $actual=='articulos.php'?'active':'' ?>"
               href="<?= $esAdmin?'../admin/articulos.php':'articulos.php' ?>">
                <i class="bi bi-box-seam"></i> Productos
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= $actual=='categorias.php'?'active':'' ?>"
               href="<?= $esAdmin?'../admin/categorias.php':'../admin/categorias.php' ?>">
                <i class="bi bi-tags"></i> Categorías
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= $actual=='pedidos.php'?'active':'' ?>"
               href="<?= $esAdmin?'../admin/pedidos.php':'pedidos.php' ?>">
                <i class="bi bi-bag-check"></i> Pedidos
            </a>
        </li>
        <?php if ($esAdmin): ?>
        <li class="nav-item">
            <a class="nav-link <?= $actual=='usuarios.php'?'active':'' ?>"
               href="../admin/usuarios.php">
                <i class="bi bi-people"></i> Usuarios
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= $actual=='informes.php'?'active':'' ?>"
               href="../admin/informes.php">
                <i class="bi bi-bar-chart"></i> Informes
            </a>
        </li>
        <?php endif; ?>
        <li class="nav-item mt-3">
            <a class="nav-link" href="../../index.php">
                <i class="bi bi-shop"></i> Ver tienda
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link text-danger"
               href="../../controllers/auth_controller.php?accion=logout">
                <i class="bi bi-box-arrow-left"></i> Cerrar sesión
            </a>
        </li>
    </ul>
</div>
