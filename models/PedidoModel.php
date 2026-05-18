<?php
// models/PedidoModel.php
require_once __DIR__ . '/../config/conectar_bd.php';

class PedidoModel {

    public static $estados = [
        0 => 'Pendiente',
        1 => 'Enviado',
        2 => 'Entregado',
        3 => 'Cancelado'
    ];

    public static function getTodos() {
        $pdo = conectar();
        $stmt = $pdo->prepare(
            "SELECT p.*, u.nombre, u.apellidos, u.email
             FROM pedidos p
             JOIN usuarios u ON p.codUsuario = u.dni
             ORDER BY p.fecha DESC, p.idPedido DESC"
        );
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public static function getPorUsuario($dni) {
        $pdo = conectar();
        $stmt = $pdo->prepare(
            "SELECT * FROM pedidos WHERE codUsuario=? ORDER BY fecha DESC"
        );
        $stmt->execute([$dni]);
        return $stmt->fetchAll();
    }

    public static function getPorId($id) {
        $pdo = conectar();
        $stmt = $pdo->prepare(
            "SELECT p.*, u.nombre, u.apellidos, u.email, u.direccion, u.localidad
             FROM pedidos p
             JOIN usuarios u ON p.codUsuario = u.dni
             WHERE p.idPedido=?"
        );
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public static function getLineas($idPedido) {
        $pdo = conectar();
        $stmt = $pdo->prepare(
            "SELECT l.*, a.nombre AS nombre_art
             FROM lineapedido l
             JOIN articulos a ON l.codArticulo = a.codigo
             WHERE l.numPedido=?"
        );
        $stmt->execute([$idPedido]);
        return $stmt->fetchAll();
    }

    public static function crear($dni, $carrito) {
        $pdo = conectar();
        $pdo->beginTransaction();
        try {
            $total = 0;
            foreach ($carrito as $item) {
                $total += $item['precio'] * $item['cantidad'];
            }

            $stmt = $pdo->prepare(
                "INSERT INTO pedidos (fecha, total, estado, codUsuario, activo)
                 VALUES (CURDATE(), ?, 0, ?, 1)"
            );
            $stmt->execute([$total, $dni]);
            $idPedido = $pdo->lastInsertId();

            $numLinea = 1;
            $stmtLinea = $pdo->prepare(
                "INSERT INTO lineapedido (numPedido, numLinea, codArticulo, cantidad, precio, descuento)
                 VALUES (?, ?, ?, ?, ?, 0)"
            );
            foreach ($carrito as $item) {
                $stmtLinea->execute([
                    $idPedido, $numLinea,
                    $item['codigo'], $item['cantidad'], $item['precio']
                ]);
                $numLinea++;
            }

            $pdo->commit();
            return $idPedido;
        } catch (Exception $e) {
            $pdo->rollBack();
            return false;
        }
    }

    public static function cambiarEstado($idPedido, $estado) {
        $pdo = conectar();
        $stmt = $pdo->prepare("UPDATE pedidos SET estado=? WHERE idPedido=?");
        return $stmt->execute([$estado, $idPedido]);
    }

    // Informes
    public static function ventasPorMes() {
        $pdo = conectar();
        $stmt = $pdo->prepare(
            "SELECT DATE_FORMAT(fecha,'%Y-%m') AS mes,
                    COUNT(*) AS num_pedidos,
                    SUM(total) AS ingresos
             FROM pedidos
             WHERE activo=1 AND estado != 3
             GROUP BY mes
             ORDER BY mes DESC
             LIMIT 12"
        );
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public static function productosMasVendidos() {
        $pdo = conectar();
        $stmt = $pdo->prepare(
            "SELECT a.nombre, SUM(l.cantidad) AS total_vendido, SUM(l.cantidad * l.precio) AS ingresos
             FROM lineapedido l
             JOIN articulos a ON l.codArticulo = a.codigo
             JOIN pedidos p ON l.numPedido = p.idPedido
             WHERE p.estado != 3
             GROUP BY l.codArticulo
             ORDER BY total_vendido DESC
             LIMIT 10"
        );
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
