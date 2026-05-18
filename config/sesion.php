<?php
// config/sesion.php
// Incluir en TODOS los archivos que necesiten sesión o control de rol

if (defined('SESION_CARGADA')) return;
define('SESION_CARGADA',true);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function estaLogueado() {
    return isset($_SESSION['usuario']);
}

function esRol($rol) {
    return estaLogueado() && $_SESSION['usuario']['rol'] === $rol;
}

function esAdminOEmpleado() {
    return estaLogueado() && in_array($_SESSION['usuario']['rol'], ['admin', 'empleado']);
}

function requiereLogin($redirigir = '../index.php') {
    if (!estaLogueado()) {
        header("Location: $redirigir");
        exit;
    }
}

function requiereRol($rol, $redirigir = '../index.php') {
    requiereLogin($redirigir);
    if (!esRol($rol)) {
        header("Location: $redirigir");
        exit;
    }
}

function requiereAdminOEmpleado($redirigir = '../index.php') {
    requiereLogin($redirigir);
    if (!esAdminOEmpleado()) {
        header("Location: $redirigir");
        exit;
    }
}
