<?php
// views/empleado/dashboard.php
require_once __DIR__ . '/../../config/sesion.php';
requiereRol('empleado', '../../controllers/auth_controller.php?accion=login_form');

// Redirigir al dashboard general de admin (mismo panel, el sidebar ya filtra por rol)
header("Location: ../admin/dashboard.php");
exit;
