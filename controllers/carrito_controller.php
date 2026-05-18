<?php
// controllers/carrito_controller.php
require_once __DIR__ . '/../config/sesion.php';
require_once __DIR__ . '/../config/conectar_bd.php';

if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = [];
}

$accion = $_GET['accion'] ?? $_POST['accion'] ?? 'ver';

switch ($accion) {

    case 'agregar':
        $codigo   = htmlspecialchars(trim($_POST['codigo'] ?? ''));
        $cantidad = max(1, (int)($_POST['cantidad'] ?? 1));

        if ($codigo) {
            $pdo = conectar();
            $stmt = $pdo->prepare("SELECT * FROM articulos WHERE codigo=? AND activo=1");
            $stmt->execute([$codigo]);
            $art = $stmt->fetch();

            if ($art) {
                $precio_final = $art['precio'] * (1 - $art['descuento'] / 100);
                if (isset($_SESSION['carrito'][$codigo])) {
                    $_SESSION['carrito'][$codigo]['cantidad'] += $cantidad;
                } else {
                    $_SESSION['carrito'][$codigo] = [
                        'codigo'   => $art['codigo'],
                        'nombre'   => $art['nombre'],
                        'precio'   => $precio_final,
                        'cantidad' => $cantidad,
                        'imagen'   => $art['imagen'],
                    ];
                }
            }
        }
        header("Location: " . ($_SERVER['HTTP_REFERER'] ?? '../index.php'));
        exit;

    case 'eliminar':
        $codigo = htmlspecialchars(trim($_GET['codigo'] ?? ''));
        if (isset($_SESSION['carrito'][$codigo])) {
            unset($_SESSION['carrito'][$codigo]);
        }
        header("Location: ../controllers/carrito_controller.php?accion=ver");
        exit;

    case 'actualizar':
        foreach ($_POST['cantidad'] ?? [] as $codigo => $qty) {
            $codigo = htmlspecialchars($codigo);
            $qty    = (int)$qty;
            if ($qty <= 0) {
                unset($_SESSION['carrito'][$codigo]);
            } elseif (isset($_SESSION['carrito'][$codigo])) {
                $_SESSION['carrito'][$codigo]['cantidad'] = $qty;
            }
        }
        header("Location: ../controllers/carrito_controller.php?accion=ver");
        exit;

    case 'vaciar':
        $_SESSION['carrito'] = [];
        header("Location: ../controllers/carrito_controller.php?accion=ver");
        exit;

    case 'ver':
    default:
        $total = 0;
        foreach ($_SESSION['carrito'] as $item) {
            $total += $item['precio'] * $item['cantidad'];
        }
        $base_url = '../';
        require __DIR__ . '/../views/shared/header.php';
        require __DIR__ . '/../views/publico/carrito.php';
        require __DIR__ . '/../views/shared/footer.php';
        break;
}
