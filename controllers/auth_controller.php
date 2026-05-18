<?php
// controllers/auth_controller.php
require_once __DIR__ . '/../config/sesion.php';
require_once __DIR__ . '/../models/UsuarioModel.php';

$accion = $_GET['accion'] ?? $_POST['accion'] ?? 'login_form';

switch ($accion) {

    case 'login_form':
        require __DIR__ . '/../views/auth/login.php';
        break;

    case 'login':
        $email = trim(filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL));
        $clave = $_POST['clave'] ?? '';

        $usuario = UsuarioModel::login($email, $clave);
        if ($usuario) {
            $_SESSION['usuario'] = [
                'dni'    => $usuario['dni'],
                'nombre' => $usuario['nombre'],
                'email'  => $usuario['email'],
                'rol'    => $usuario['rol'],
            ];
            if (!empty($_SESSION['redirigir_tras_login'])) {
            $url = $_SESSION['redirigir_tras_login'];
            unset($_SESSION['redirigir_tras_login']);
            header("Location: $url");
            exit;
            }
            // Redirigir según rol
            switch ($usuario['rol']) {
                case 'admin':
                    header("Location: /views/admin/dashboard.php"); break;
                case 'empleado':
                    header("Location: /views/empleado/dashboard.php"); break;
                default:
                    header("Location: /index.php"); break;
            }
            exit;
        } else {
            $_SESSION['error_login'] = "Email o contraseña incorrectos.";
            header("Location: ../controllers/auth_controller.php?accion=login_form");
            exit;
        }

    case 'registro_form':
        require __DIR__ . '/../views/auth/registro.php';
        break;

    case 'registro':
        $datos = [
            'dni'       => trim(htmlspecialchars($_POST['dni'] ?? '')),
            'nombre'    => trim(htmlspecialchars($_POST['nombre'] ?? '')),
            'apellidos' => trim(htmlspecialchars($_POST['apellidos'] ?? '')),
            'email'     => trim(filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL)),
            'clave'     => $_POST['clave'] ?? '',
        ];

        // Validación básica
        if (empty($datos['dni']) || empty($datos['nombre']) || empty($datos['email']) || empty($datos['clave'])) {
            $_SESSION['error_registro'] = "Rellena todos los campos obligatorios.";
            header("Location: ../controllers/auth_controller.php?accion=registro_form");
            exit;
        }

        if (UsuarioModel::registrar($datos)) {
            $_SESSION['ok_registro'] = "Registro completado. Ya puedes iniciar sesión.";
            header("Location: ../controllers/auth_controller.php?accion=login_form");
        } else {
            $_SESSION['error_registro'] = "El email o DNI ya están registrados.";
            header("Location: ../controllers/auth_controller.php?accion=registro_form");
        }
        exit;

    case 'logout':
        session_destroy();
        header("Location: /index.php");
        exit;
}
