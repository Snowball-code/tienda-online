<?php
// views/empleado/articulos.php — igual que admin pero redirige allí
require_once __DIR__ . '/../../config/sesion.php';
requiereAdminOEmpleado('../../controllers/auth_controller.php?accion=login_form');
header("Location: ../admin/articulos.php");
exit;
