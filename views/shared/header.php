<?php
// views/shared/header.php
require_once __DIR__ . '/../../config/sesion.php';
require_once __DIR__ . '/../../config/conectar_bd.php';

// Cargar categorías para el menú
$pdo = conectar();
$stmt = $pdo->prepare("SELECT * FROM categorias WHERE activo=1 AND codCategoriaPadre IS NULL ORDER BY nombre");
$stmt->execute();
$categorias_menu = $stmt->fetchAll();

// Carrito: contar items en sesión
$num_carrito = 0;
if (isset($_SESSION['carrito'])) {
    foreach ($_SESSION['carrito'] as $item) {
        $num_carrito += $item['cantidad'];
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tienda Online</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="<?= $base_url ?? '../' ?>css/estilo.css">
</head>
<body>

<!-- Barra superior -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= $base_url ?? '../' ?>index.php">
            <i class="bi bi-shop"></i> MiTienda
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navMenu">
            <!-- Categorías dinámicas -->
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link" href="<?= $base_url ?? '../' ?>index.php">Inicio</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Categorías</a>
                    <ul class="dropdown-menu">
                        <?php foreach ($categorias_menu as $cat): ?>
                        <li>
                            <a class="dropdown-item" href="<?= $base_url ?? '../' ?>index.php?accion=catalogo&categoria=<?= $cat['codigo'] ?>">
                                <?= htmlspecialchars($cat['nombre']) ?>
                            </a>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= $base_url ?? '//' ?>views/publico/envios.php">
                        <i class="bi bi-truck"></i> Envíos
                    </a>
                </li>

            </ul>

            <!-- Carrito + Usuario -->
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item me-2">
                    <a class="nav-link" href="<?= $base_url ?? '../' ?>controllers/carrito_controller.php?accion=ver">
                        <i class="bi bi-cart3"></i>
                        <span class="badge bg-danger"><?= $num_carrito ?></span>
                    </a>
                </li>

                <?php if (estaLogueado()): ?>
                    <?php if (esRol('admin') || esRol('empleado')): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= $base_url ?? '../' ?>views/<?= $_SESSION['usuario']['rol'] ?>/dashboard.php">
                            <i class="bi bi-speedometer2"></i> Panel
                        </a>
                    </li>
                    <?php endif; ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle"></i> <?= htmlspecialchars($_SESSION['usuario']['nombre']) ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="<?= $base_url ?? '../' ?>views/cliente/perfil.php">Mi perfil</a></li>
                            <li><a class="dropdown-item" href="<?= $base_url ?? '../' ?>views/cliente/mis_pedidos.php">Mis pedidos</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="<?= $base_url ?? '../' ?>controllers/auth_controller.php?accion=logout">Cerrar sesión</a></li>
                        </ul>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= $base_url ?? '../' ?>controllers/auth_controller.php?accion=login_form">
                            <i class="bi bi-box-arrow-in-right"></i> Login
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= $base_url ?? '../' ?>controllers/auth_controller.php?accion=registro_form">
                            <i class="bi bi-person-plus"></i> Registrarse
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
<!-- fin header -->
