<?php
// views/auth/login.php
require_once __DIR__ . '/../../config/sesion.php';
$base_url = '../../';
require __DIR__ . '/../shared/header.php';
?>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card shadow">
                <div class="card-header bg-dark text-white text-center">
                    <h4><i class="bi bi-box-arrow-in-right"></i> Iniciar sesión</h4>
                </div>
                <div class="card-body">
                    <?php if (isset($_SESSION['error_login'])): ?>
                        <div class="alert alert-danger"><?= $_SESSION['error_login']; unset($_SESSION['error_login']); ?></div>
                    <?php endif; ?>
                    <?php if (isset($_SESSION['ok_registro'])): ?>
                        <div class="alert alert-success"><?= $_SESSION['ok_registro']; unset($_SESSION['ok_registro']); ?></div>
                    <?php endif; ?>

                    <form action="/controllers/auth_controller.php" method="POST">
                        <input type="hidden" name="accion" value="login">
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" required autofocus>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Contraseña</label>
                            <input type="password" name="clave" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-dark w-100">Entrar</button>
                    </form>
                </div>
                <div class="card-footer text-center text-muted">
                    ¿No tienes cuenta?
                    <a href="/controllers/auth_controller.php?accion=registro_form">Regístrate</a>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require __DIR__ . '/../shared/footer.php'; ?>
