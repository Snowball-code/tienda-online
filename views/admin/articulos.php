<?php
// views/admin/articulos.php
require_once __DIR__ . '/../../config/sesion.php';
requiereAdminOEmpleado('../../controllers/auth_controller.php?accion=login_form');
require_once __DIR__ . '/../../models/ArticuloModel.php';
require_once __DIR__ . '/../../models/CategoriaModel.php';

$accion    = $_GET['accion'] ?? 'listar';
$msg = $error = '';

// --- PROCESAR FORMULARIOS ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? 'listar';

    // Subida de imagen
    $imagen = null;
    if (!empty($_FILES['imagen']['name'])) {
        $ext  = strtolower(pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION));
        $permitidos = ['jpg','jpeg','png','gif','webp'];
        if (in_array($ext, $permitidos)) {
            $nombre = uniqid('img_') . '.' . $ext;
            $ruta   = __DIR__ . '/../../uploads/img/' . $nombre;
            if (move_uploaded_file($_FILES['imagen']['tmp_name'], $ruta)) {
                $imagen = 'uploads/img/' . $nombre;
            }
        } else {
            $error = "Formato de imagen no permitido.";
        }
    }

    if (!$error) {
        $datos = [
            'codigo'      => trim(htmlspecialchars($_POST['codigo'] ?? '')),
            'nombre'      => trim(htmlspecialchars($_POST['nombre'] ?? '')),
            'descripcion' => trim(htmlspecialchars($_POST['descripcion'] ?? '')),
            'categoria'   => (int)($_POST['categoria'] ?? 0),
            'precio'      => (float)($_POST['precio'] ?? 0),
            'descuento'   => (float)($_POST['descuento'] ?? 0),
        ];

        if ($accion === 'insertar') {
            if (ArticuloModel::insertar($datos, $imagen)) $msg = "Producto añadido correctamente.";
            else $error = "Error al añadir el producto (código duplicado?).";
        } elseif ($accion === 'actualizar') {
            if (ArticuloModel::actualizar($datos['codigo'], $datos, $imagen)) $msg = "Producto actualizado.";
            else $error = "Error al actualizar.";
        }
    }
    $accion = 'listar';
}

// Alta/baja lógica
if ($accion === 'baja' || $accion === 'alta') {
    $codigo = htmlspecialchars($_GET['codigo'] ?? '');
    ArticuloModel::altaBaja($codigo, $accion === 'alta' ? 1 : 0);
    $msg = $accion === 'alta' ? "Producto activado." : "Producto desactivado.";
    $accion = 'listar';
}

$articulos  = ArticuloModel::getTodos();
$categorias = CategoriaModel::getTodas(true);

// Artículo a editar
$editando = null;
if ($accion === 'editar') {
    $editando = ArticuloModel::getPorCodigo(htmlspecialchars($_GET['codigo'] ?? ''));
}

$base_url = '../../';
require __DIR__ . '/../shared/header.php';
?>
<div class="container-fluid">
<div class="row">
<?php require __DIR__ . '/../shared/sidebar_admin.php'; ?>
<div class="col-md-10 py-4">
    <h3><i class="bi bi-box-seam"></i> Gestión de productos</h3>

    <?php if ($msg): ?><div class="alert alert-success"><?= $msg ?></div><?php endif; ?>
    <?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>

    <!-- Formulario alta/edición -->
    <div class="card mb-4">
        <div class="card-header bg-dark text-white">
            <?= $editando ? 'Editar producto' : 'Añadir nuevo producto' ?>
        </div>
        <div class="card-body">
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="accion" value="<?= $editando ? 'actualizar' : 'insertar' ?>">
                <div class="row g-3">
                    <div class="col-md-2">
                        <label class="form-label">Código *</label>
                        <input type="text" name="codigo" class="form-control" maxlength="8" required
                               value="<?= htmlspecialchars($editando['codigo'] ?? '') ?>"
                               <?= $editando ? 'readonly' : '' ?>>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Nombre *</label>
                        <input type="text" name="nombre" class="form-control" required
                               value="<?= htmlspecialchars($editando['nombre'] ?? '') ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Categoría *</label>
                        <select name="categoria" class="form-select" required>
                            <option value="">-- Selecciona --</option>
                            <?php foreach ($categorias as $cat): ?>
                            <option value="<?= $cat['codigo'] ?>"
                                <?= ($editando['categoria'] ?? '') == $cat['codigo'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($cat['nombre']) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Precio (€) *</label>
                        <input type="number" name="precio" class="form-control"
                               step="0.01" min="0" required
                               value="<?= $editando['precio'] ?? '' ?>">
                    </div>
                    <div class="col-md-1">
                        <label class="form-label">Dto. (%)</label>
                        <input type="number" name="descuento" class="form-control"
                               min="0" max="100"
                               value="<?= $editando['descuento'] ?? 0 ?>">
                    </div>
                    <div class="col-md-8">
                        <label class="form-label">Descripción</label>
                        <input type="text" name="descripcion" class="form-control" maxlength="200"
                               value="<?= htmlspecialchars($editando['descripcion'] ?? '') ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Imagen</label>
                        <input type="file" name="imagen" class="form-control" accept="image/*">
                    </div>
                </div>
                <div class="mt-3">
                    <button type="submit" class="btn btn-dark">
                        <i class="bi bi-save"></i> <?= $editando ? 'Actualizar' : 'Añadir producto' ?>
                    </button>
                    <?php if ($editando): ?>
                    <a href="articulos.php" class="btn btn-outline-secondary ms-2">Cancelar</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <!-- Listado -->
    <div class="table-responsive">
        <table class="table table-sm table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Código</th><th>Nombre</th><th>Categoría</th>
                    <th>Precio</th><th>Dto.</th><th>Estado</th><th>Acciones</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($articulos as $art): ?>
            <tr class="<?= $art['activo'] ? '' : 'table-secondary text-muted' ?>">
                <td><?= htmlspecialchars($art['codigo']) ?></td>
                <td><?= htmlspecialchars($art['nombre']) ?></td>
                <td><?= htmlspecialchars($art['nombre_cat']) ?></td>
                <td><?= number_format($art['precio'], 2) ?> €</td>
                <td><?= $art['descuento'] ?>%</td>
                <td>
                    <span class="badge bg-<?= $art['activo'] ? 'success' : 'secondary' ?>">
                        <?= $art['activo'] ? 'Activo' : 'Inactivo' ?>
                    </span>
                </td>
                <td>
                    <a href="articulos.php?accion=editar&codigo=<?= urlencode($art['codigo']) ?>"
                       class="btn btn-sm btn-outline-dark">
                        <i class="bi bi-pencil"></i>
                    </a>
                    <?php if ($art['activo']): ?>
                    <a href="articulos.php?accion=baja&codigo=<?= urlencode($art['codigo']) ?>"
                       class="btn btn-sm btn-outline-danger"
                       onclick="return confirm('¿Desactivar este producto?')">
                        <i class="bi bi-eye-slash"></i>
                    </a>
                    <?php else: ?>
                    <a href="articulos.php?accion=alta&codigo=<?= urlencode($art['codigo']) ?>"
                       class="btn btn-sm btn-outline-success">
                        <i class="bi bi-eye"></i>
                    </a>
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
