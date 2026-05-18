<?php
// views/auth/registro.php
require_once __DIR__ . '/../../config/sesion.php';
$base_url = '../../';
require __DIR__ . '/../shared/header.php';
?>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow">
                <div class="card-header bg-dark text-white text-center">
                    <h4><i class="bi bi-person-plus"></i> Crear cuenta</h4>
                </div>
                <div class="card-body">
                    <?php if (isset($_SESSION['error_registro'])): ?>
                        <div class="alert alert-danger"><?= $_SESSION['error_registro']; unset($_SESSION['error_registro']); ?></div>
                    <?php endif; ?>

                    <form action="../../controllers/auth_controller.php" method="POST">
                        <input type="hidden" name="accion" value="registro">
                        <div class="mb-3">
                            <label class="form-label">DNI *</label>
                            <input type="text" name="dni" class="form-control" maxlength="9" required
                                   placeholder="12345678A">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Nombre *</label>
                            <input type="text" name="nombre" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Apellidos</label>
                            <input type="text" name="apellidos" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email *</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Contraseña *</label>
                            <input type="password" name="clave" class="form-control" required minlength="6">
                        </div>
                        <button type="submit" class="btn btn-dark w-100">Registrarme</button>
                    </form>
                </div>
                <div class="card-footer text-center text-muted">
                    ¿Ya tienes cuenta?
                    <a href="../../controllers/auth_controller.php?accion=login_form">Inicia sesión</a>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require __DIR__ . '/../shared/footer.php'; ?>
