<?php
// views/admin/usuarios.php  — SOLO ADMIN
require_once __DIR__ . '/../../config/sesion.php';
requiereRol('admin', '../../controllers/auth_controller.php?accion=login_form');
require_once __DIR__ . '/../../models/UsuarioModel.php';

$accion = $_GET['accion'] ?? 'listar';
$msg = $error = '';

// Alta/baja lógica
if ($accion === 'baja' || $accion === 'alta') {
    $dni = htmlspecialchars($_GET['dni'] ?? '');
    // No puede darse de baja a sí mismo
    if ($dni === $_SESSION['usuario']['dni']) {
        $error = "No puedes modificar tu propio estado.";
    } else {
        UsuarioModel::altaBaja($dni, $accion === 'alta' ? 1 : 0);
        $msg = $accion === 'alta' ? "Usuario activado." : "Usuario desactivado.";
    }
    $accion = 'listar';
}

// Cambiar rol
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['accion'] ?? '') === 'cambiar_rol') {
    $dni = htmlspecialchars($_POST['dni'] ?? '');
    $rol = htmlspecialchars($_POST['rol'] ?? '');
    $rolesValidos = ['cliente', 'empleado', 'admin'];
    if ($dni === $_SESSION['usuario']['dni']) {
        $error = "No puedes cambiar tu propio rol.";
    } elseif (in_array($rol, $rolesValidos)) {
        UsuarioModel::cambiarRol($dni, $rol);
        $msg = "Rol actualizado.";
    }
    $accion = 'listar';
}

// Crear nuevo usuario (empleado/admin)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['accion'] ?? '') === 'crear') {
    $datos = [
        'dni'       => trim(htmlspecialchars($_POST['dni'] ?? '')),
        'nombre'    => trim(htmlspecialchars($_POST['nombre'] ?? '')),
        'apellidos' => trim(htmlspecialchars($_POST['apellidos'] ?? '')),
        'email'     => trim(filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL)),
        'clave'     => $_POST['clave'] ?? 'Tienda1234',
    ];
    $rol = in_array($_POST['rol'] ?? '', ['cliente','empleado','admin']) ? $_POST['rol'] : 'cliente';

    if (UsuarioModel::registrar($datos)) {
        // Cambiar rol si no es cliente
        if ($rol !== 'cliente') UsuarioModel::cambiarRol($datos['dni'], $rol);
        $msg = "Usuario creado correctamente.";
    } else {
        $error = "Error: DNI o email ya existe.";
    }
    $accion = 'listar';
}

$usuarios = UsuarioModel::getTodos();
$base_url = '../../';
require __DIR__ . '/../shared/header.php';
?>
<div class="container-fluid">
<div class="row">
<?php require __DIR__ . '/../shared/sidebar_admin.php'; ?>
<div class="col-md-10 py-4">
    <h3><i class="bi bi-people"></i> Gestión de usuarios</h3>
    <?php if ($msg): ?><div class="alert alert-success"><?= $msg ?></div><?php endif; ?>
    <?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>

    <!-- Formulario nuevo usuario -->
    <div class="card mb-4">
        <div class="card-header bg-dark text-white">Crear nuevo usuario</div>
        <div class="card-body">
            <form method="POST">
                <input type="hidden" name="accion" value="crear">
                <div class="row g-3">
                    <div class="col-md-2">
                        <label class="form-label">DNI *</label>
                        <input type="text" name="dni" class="form-control" maxlength="9" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Nombre *</label>
                        <input type="text" name="nombre" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Apellidos</label>
                        <input type="text" name="apellidos" class="form-control">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Email *</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Contraseña</label>
                        <input type="text" name="clave" class="form-control"
                               placeholder="Tienda1234" value="Tienda1234">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Rol *</label>
                        <select name="rol" class="form-select">
                            <option value="cliente">Cliente</option>
                            <option value="empleado">Empleado</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-dark w-100">
                            <i class="bi bi-person-plus"></i> Crear
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Listado -->
    <div class="table-responsive">
        <table class="table table-hover table-sm align-middle">
            <thead class="table-dark">
                <tr><th>DNI</th><th>Nombre</th><th>Email</th><th>Rol</th><th>Estado</th><th>Cambiar rol</th><th>Acciones</th></tr>
            </thead>
            <tbody>
            <?php foreach ($usuarios as $u):
                $esMiCuenta = $u['dni'] === $_SESSION['usuario']['dni'];
            ?>
            <tr class="<?= $u['activo'] ? '' : 'table-secondary text-muted' ?>">
                <td><?= htmlspecialchars($u['dni']) ?></td>
                <td><?= htmlspecialchars($u['nombre'] . ' ' . $u['apellidos']) ?></td>
                <td><?= htmlspecialchars($u['email']) ?></td>
                <td>
                    <span class="badge bg-<?= ['cliente'=>'primary','empleado'=>'info','admin'=>'danger'][$u['rol']] ?? 'secondary' ?>">
                        <?= $u['rol'] ?>
                    </span>
                </td>
                <td>
                    <span class="badge bg-<?= $u['activo'] ? 'success' : 'secondary' ?>">
                        <?= $u['activo'] ? 'Activo' : 'Inactivo' ?>
                    </span>
                </td>
                <td>
                    <?php if (!$esMiCuenta): ?>
                    <form method="POST" class="d-flex gap-1">
                        <input type="hidden" name="accion" value="cambiar_rol">
                        <input type="hidden" name="dni" value="<?= htmlspecialchars($u['dni']) ?>">
                        <select name="rol" class="form-select form-select-sm" style="width:110px">
                            <?php foreach (['cliente','empleado','admin'] as $r): ?>
                            <option value="<?= $r ?>" <?= $u['rol']===$r?'selected':'' ?>><?= $r ?></option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit" class="btn btn-sm btn-outline-dark">
                            <i class="bi bi-check"></i>
                        </button>
                    </form>
                    <?php else: ?>
                    <span class="text-muted small">Tu cuenta</span>
                    <?php endif; ?>
                </td>
                <td>
                    <?php if (!$esMiCuenta): ?>
                        <?php if ($u['activo']): ?>
                        <a href="usuarios.php?accion=baja&dni=<?= urlencode($u['dni']) ?>"
                           class="btn btn-sm btn-outline-danger"
                           onclick="return confirm('¿Dar de baja a este usuario?')">
                            <i class="bi bi-person-dash"></i>
                        </a>
                        <?php else: ?>
                        <a href="usuarios.php?accion=alta&dni=<?= urlencode($u['dni']) ?>"
                           class="btn btn-sm btn-outline-success">
                            <i class="bi bi-person-check"></i>
                        </a>
                        <?php endif; ?>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
</div>
</div>
<?php require __DIR__ . '/../shared/footer.php'; ?>
