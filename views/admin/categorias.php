<?php
// views/admin/categorias.php
require_once __DIR__ . '/../../config/sesion.php';
requiereAdminOEmpleado('../../controllers/auth_controller.php?accion=login_form');
require_once __DIR__ . '/../../models/CategoriaModel.php';

$accion = $_GET['accion'] ?? 'listar';
$msg = $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion2 = $_POST['accion'] ?? '';
    $datos = [
        'nombre'            => trim(htmlspecialchars($_POST['nombre'] ?? '')),
        'codCategoriaPadre' => !empty($_POST['codCategoriaPadre']) ? (int)$_POST['codCategoriaPadre'] : null,
    ];
    if ($accion2 === 'insertar') {
        CategoriaModel::insertar($datos) ? $msg = "Categoría añadida." : $error = "Error al añadir.";
    } elseif ($accion2 === 'actualizar') {
        CategoriaModel::actualizar((int)$_POST['codigo'], $datos) ? $msg = "Categoría actualizada." : $error = "Error.";
    }
    $accion = 'listar';
}

if ($accion === 'baja' || $accion === 'alta') {
    CategoriaModel::altaBaja((int)$_GET['id'], $accion === 'alta' ? 1 : 0);
    $msg = "Estado cambiado.";
    $accion = 'listar';
}

$categorias = CategoriaModel::getTodas();
$editando   = null;
if ($accion === 'editar') {
    $editando = CategoriaModel::getPorCodigo((int)($_GET['id'] ?? 0));
}

$base_url = '../../';
require __DIR__ . '/../shared/header.php';
?>
<div class="container-fluid">
<div class="row">
<?php require __DIR__ . '/../shared/sidebar_admin.php'; ?>
<div class="col-md-10 py-4">
    <h3><i class="bi bi-tags"></i> Gestión de categorías</h3>
    <?php if ($msg): ?><div class="alert alert-success"><?= $msg ?></div><?php endif; ?>
    <?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>

    <!-- Formulario -->
    <div class="card mb-4">
        <div class="card-header bg-dark text-white">
            <?= $editando ? 'Editar categoría' : 'Nueva categoría' ?>
        </div>
        <div class="card-body">
            <form method="POST">
                <input type="hidden" name="accion" value="<?= $editando ? 'actualizar' : 'insertar' ?>">
                <?php if ($editando): ?>
                <input type="hidden" name="codigo" value="<?= $editando['codigo'] ?>">
                <?php endif; ?>
                <div class="row g-3">
                    <div class="col-md-5">
                        <label class="form-label">Nombre *</label>
                        <input type="text" name="nombre" class="form-control" required
                               value="<?= htmlspecialchars($editando['nombre'] ?? '') ?>">
                    </div>
                    <div class="col-md-5">
                        <label class="form-label">Categoría padre (opcional)</label>
                        <select name="codCategoriaPadre" class="form-select">
                            <option value="">— Sin padre (categoría raíz) —</option>
                            <?php foreach ($categorias as $cat):
                                if ($editando && $cat['codigo'] == $editando['codigo']) continue;
                            ?>
                            <option value="<?= $cat['codigo'] ?>"
                                <?= ($editando['codCategoriaPadre'] ?? '') == $cat['codigo'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($cat['nombre']) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-2 d-flex align-items-end gap-2">
                        <button type="submit" class="btn btn-dark">
                            <i class="bi bi-save"></i> <?= $editando ? 'Actualizar' : 'Añadir' ?>
                        </button>
                        <?php if ($editando): ?>
                        <a href="categorias.php" class="btn btn-outline-secondary">Cancelar</a>
                        <?php endif; ?>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Listado -->
    <table class="table table-hover table-sm">
        <thead class="table-dark">
            <tr><th>Código</th><th>Nombre</th><th>Padre</th><th>Estado</th><th>Acciones</th></tr>
        </thead>
        <tbody>
        <?php foreach ($categorias as $cat): ?>
        <tr class="<?= $cat['activo'] ? '' : 'table-secondary text-muted' ?>">
            <td><?= $cat['codigo'] ?></td>
            <td><?= htmlspecialchars($cat['nombre']) ?></td>
            <td><?= htmlspecialchars($cat['nombre_padre'] ?? '—') ?></td>
            <td>
                <span class="badge bg-<?= $cat['activo'] ? 'success' : 'secondary' ?>">
                    <?= $cat['activo'] ? 'Activa' : 'Inactiva' ?>
                </span>
            </td>
            <td>
                <a href="categorias.php?accion=editar&id=<?= $cat['codigo'] ?>"
                   class="btn btn-sm btn-outline-dark"><i class="bi bi-pencil"></i></a>
                <?php if ($cat['activo']): ?>
                <a href="categorias.php?accion=baja&id=<?= $cat['codigo'] ?>"
                   class="btn btn-sm btn-outline-danger"
                   onclick="return confirm('¿Desactivar?')">
                   <i class="bi bi-eye-slash"></i></a>
                <?php else: ?>
                <a href="categorias.php?accion=alta&id=<?= $cat['codigo'] ?>"
                   class="btn btn-sm btn-outline-success">
                   <i class="bi bi-eye"></i></a>
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
</div>
</div>
<?php require __DIR__ . '/../shared/footer.php'; ?>
