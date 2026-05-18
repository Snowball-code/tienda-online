<?php
// views/cliente/perfil.php
require_once __DIR__ . '/../../config/sesion.php';
requiereLogin('../../controllers/auth_controller.php?accion=login_form');
require_once __DIR__ . '/../../models/UsuarioModel.php';

$usuario = UsuarioModel::getPorDni($_SESSION['usuario']['dni']);
$ok = $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? '';
    if ($accion === 'perfil') {
        $datos = [
            'nombre'    => trim(htmlspecialchars($_POST['nombre'] ?? '')),
            'apellidos' => trim(htmlspecialchars($_POST['apellidos'] ?? '')),
            'direccion' => trim(htmlspecialchars($_POST['direccion'] ?? '')),
            'localidad' => trim(htmlspecialchars($_POST['localidad'] ?? '')),
            'provincia' => trim(htmlspecialchars($_POST['provincia'] ?? '')),
            'telefono'  => trim(htmlspecialchars($_POST['telefono'] ?? '')),
            'email'     => trim(filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL)),
        ];
        if (UsuarioModel::actualizarPerfil($usuario['dni'], $datos)) {
            $_SESSION['usuario']['nombre'] = $datos['nombre'];
            $ok = "Perfil actualizado correctamente.";
            $usuario = UsuarioModel::getPorDni($usuario['dni']);
        } else {
            $error = "Error al actualizar el perfil.";
        }
    } elseif ($accion === 'clave') {
        $actual = $_POST['clave_actual'] ?? '';
        $nueva  = $_POST['clave_nueva'] ?? '';
        if (password_verify($actual, $usuario['clave'])) {
            UsuarioModel::cambiarClave($usuario['dni'], $nueva);
            $ok = "Contraseña cambiada correctamente.";
        } else {
            $error = "La contraseña actual no es correcta.";
        }
    }
}

$base_url = '../../';
require __DIR__ . '/../shared/header.php';
?>
<div class="container mt-4">
    <h3><i class="bi bi-person-circle"></i> Mi perfil</h3>
    <?php if ($ok): ?><div class="alert alert-success"><?= $ok ?></div><?php endif; ?>
    <?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>

    <div class="row mt-3">
        <!-- Datos personales -->
        <div class="col-md-7">
            <div class="card mb-4">
                <div class="card-header bg-dark text-white">Datos personales</div>
                <div class="card-body">
                    <form method="POST">
                        <input type="hidden" name="accion" value="perfil">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Nombre *</label>
                                <input type="text" name="nombre" class="form-control"
                                       value="<?= htmlspecialchars($usuario['nombre']) ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Apellidos</label>
                                <input type="text" name="apellidos" class="form-control"
                                       value="<?= htmlspecialchars($usuario['apellidos'] ?? '') ?>">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Email *</label>
                                <input type="email" name="email" class="form-control"
                                       value="<?= htmlspecialchars($usuario['email']) ?>" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Dirección</label>
                                <input type="text" name="direccion" class="form-control"
                                       value="<?= htmlspecialchars($usuario['direccion'] ?? '') ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Localidad</label>
                                <input type="text" name="localidad" class="form-control"
                                       value="<?= htmlspecialchars($usuario['localidad'] ?? '') ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Provincia</label>
                                <input type="text" name="provincia" class="form-control"
                                       value="<?= htmlspecialchars($usuario['provincia'] ?? '') ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Teléfono</label>
                                <input type="text" name="telefono" class="form-control"
                                       value="<?= htmlspecialchars($usuario['telefono'] ?? '') ?>">
                            </div>
                        </div>
                        <button type="submit" class="btn btn-dark mt-3">
                            <i class="bi bi-save"></i> Guardar cambios
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Cambiar contraseña -->
        <div class="col-md-5">
            <div class="card">
                <div class="card-header bg-dark text-white">Cambiar contraseña</div>
                <div class="card-body">
                    <form method="POST">
                        <input type="hidden" name="accion" value="clave">
                        <div class="mb-3">
                            <label class="form-label">Contraseña actual</label>
                            <input type="password" name="clave_actual" class="form-control" required autocomplete="current-password">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Nueva contraseña</label>
                            <input type="password" name="clave_nueva" class="form-control"
                                   required minlength="6" autocomplete="new-password">
                        </div>
                        <button type="submit" class="btn btn-outline-dark w-100">
                            <i class="bi bi-key"></i> Cambiar contraseña
                        </button>
                    </form>
                </div>
            </div>
            <div class="mt-3">
                <a href="mis_pedidos.php" class="btn btn-outline-dark w-100">
                    <i class="bi bi-list-ul"></i> Ver mis pedidos
                </a>
            </div>
        </div>
    </div>
</div>
<?php require __DIR__ . '/../shared/footer.php'; ?>
