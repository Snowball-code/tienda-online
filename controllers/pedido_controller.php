<?php
// controllers/pedido_controller.php
require_once __DIR__ . '/../config/conectar_bd.php';
require_once __DIR__ . '/../config/sesion.php';
require_once __DIR__ . '/../models/PedidoModel.php';

$accion = $_GET['accion'] ?? $_POST['accion'] ?? 'finalizar';

switch ($accion) {

    case 'finalizar':
        if (empty($_SESSION['carrito'])) {
            header("Location: ../index.php");
            exit;
        }
        $total = 0;
        foreach ($_SESSION['carrito'] as $item) {
            $total += $item['precio'] * $item['cantidad'];
        }
        $base_url = '../';
        require __DIR__ . '/../views/shared/header.php';
        require __DIR__ . '/../views/publico/checkout.php';
        require __DIR__ . '/../views/shared/footer.php';
        break;

    case 'confirmar':
        if (empty($_SESSION['carrito'])) {
            header("Location: ../index.php");
            exit;
        }

        if (estaLogueado()) {
            // Usuario registrado
            $dni = $_SESSION['usuario']['dni'];
        } else {
            // Compra como invitado
            $nombre    = trim(htmlspecialchars($_POST['invitado_nombre'] ?? ''));
            $email     = trim(htmlspecialchars($_POST['invitado_email'] ?? ''));
            $direccion = trim(htmlspecialchars($_POST['invitado_direccion'] ?? ''));

            if (empty($nombre) || empty($email)) {
                $_SESSION['error_checkout'] = "Por favor, introduce tu nombre y email para continuar.";
                header("Location: ../controllers/pedido_controller.php?accion=finalizar");
                exit;
            }

            // Guardar datos del invitado en sesión por si vuelve atrás
            $_SESSION['invitado'] = [
                'nombre'    => $nombre,
                'email'     => $email,
                'direccion' => $direccion,
            ];

            // DNI del usuario invitado genérico en la BD
            $dni = '00000000X';
        }

        $idPedido = PedidoModel::crear($dni, $_SESSION['carrito']);
        if ($idPedido) {
            $_SESSION['carrito']   = [];
            $_SESSION['pedido_ok'] = $idPedido;
            unset($_SESSION['invitado']);
            header("Location: ../controllers/pedido_controller.php?accion=gracias");
        } else {
            header("Location: ../controllers/carrito_controller.php?accion=ver");
        }
        exit;

    case 'gracias':
        $idPedido = $_SESSION['pedido_ok'] ?? null;
        unset($_SESSION['pedido_ok']);
        $base_url = '../';
        require __DIR__ . '/../views/shared/header.php';
        require __DIR__ . '/../views/publico/pedido_ok.php';
        require __DIR__ . '/../views/shared/footer.php';
        break;
}