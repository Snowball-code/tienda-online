<?php
// index.php - Router principal / Página de inicio
require_once __DIR__ . '/config/sesion.php';
require_once __DIR__ . '/config/conectar_bd.php';

$accion = $_GET['accion'] ?? 'inicio';
$base_url = './';
require __DIR__ . '/views/shared/header.php';

$pdo = conectar();

switch ($accion) {

    case 'inicio':
    default:
        // Mostrar artículos destacados (los primeros 8 activos)
        $stmt = $pdo->prepare(
            "SELECT a.*, c.nombre AS nombre_cat
             FROM articulos a
             JOIN categorias c ON a.categoria = c.codigo
             WHERE a.activo = 1
             ORDER BY a.codigo
             LIMIT 8"
        );
        $stmt->execute();
        $articulos = $stmt->fetchAll();
        require __DIR__ . '/views/publico/inicio.php';
        break;

    case 'catalogo':
        $categoria_id = (int)($_GET['categoria'] ?? 0);
        $busqueda     = htmlspecialchars(trim($_GET['busqueda'] ?? ''));

        // Ordenación
        $orden = $_GET['orden'] ?? 'nombre_asc';
        $orden_sql = match($orden) {
            'nombre_desc' => 'a.nombre DESC',
            'precio_asc'  => 'a.precio ASC',
            'precio_desc' => 'a.precio DESC',
            default       => 'a.nombre ASC',
        };

        $sql = "SELECT a.*, c.nombre AS nombre_cat
                FROM articulos a
                JOIN categorias c ON a.categoria = c.codigo
                WHERE a.activo = 1";
        $params = [];

        if ($categoria_id > 0) {
            // Incluye también subcategorías
            $sql .= " AND (a.categoria = ? OR c.codCategoriaPadre = ?)";
            $params[] = $categoria_id;
            $params[] = $categoria_id;
        }
        if ($busqueda !== '') {
            $sql .= " AND (a.nombre LIKE ? OR a.descripcion LIKE ? OR a.codigo LIKE ?)";
            $params[] = "%$busqueda%";
            $params[] = "%$busqueda%";
            $params[] = "%$busqueda%";
        }
        $sql .= " ORDER BY $orden_sql";

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $articulos = $stmt->fetchAll();

        // Nombre categoría seleccionada
        $nombre_cat = 'Todos los productos';
        if ($categoria_id > 0) {
            $stmtCat = $pdo->prepare("SELECT nombre FROM categorias WHERE codigo=?");
            $stmtCat->execute([$categoria_id]);
            $cat = $stmtCat->fetch();
            if ($cat) $nombre_cat = $cat['nombre'];
        }
        require __DIR__ . '/views/publico/catalogo.php';
        break;

    case 'detalle':
        $codigo = trim($_GET['codigo'] ?? '');
        $stmt = $pdo->prepare(
            "SELECT a.*, c.nombre AS nombre_cat
             FROM articulos a
             JOIN categorias c ON a.categoria = c.codigo
             WHERE a.codigo = ? AND a.activo = 1"
        );
        $stmt->execute([$codigo]);
        $articulo = $stmt->fetch();
        if (!$articulo) {
            echo "<div class='container mt-4'><div class='alert alert-warning'>Producto no encontrado.</div></div>";
        } else {
            require __DIR__ . '/views/publico/detalle_articulo.php';
        }
        break;
}

require __DIR__ . '/views/shared/footer.php';