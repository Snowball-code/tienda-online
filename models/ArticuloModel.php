<?php
// models/ArticuloModel.php
require_once __DIR__ . '/../config/conectar_bd.php';

class ArticuloModel {

    public static function getTodos($soloActivos = false) {
        $pdo = conectar();
        $sql = "SELECT a.*, c.nombre AS nombre_cat
                FROM articulos a
                JOIN categorias c ON a.categoria = c.codigo";
        if ($soloActivos) $sql .= " WHERE a.activo = 1";
        $sql .= " ORDER BY a.nombre";
        $stmt = $pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public static function getPorCodigo($codigo) {
        $pdo = conectar();
        $stmt = $pdo->prepare("SELECT * FROM articulos WHERE codigo = ?");
        $stmt->execute([$codigo]);
        return $stmt->fetch();
    }

    public static function insertar($datos, $imagen = null) {
        $pdo = conectar();
        $stmt = $pdo->prepare(
            "INSERT INTO articulos (codigo, nombre, descripcion, categoria, precio, descuento, imagen, activo)
             VALUES (?, ?, ?, ?, ?, ?, ?, 1)"
        );
        return $stmt->execute([
            $datos['codigo'], $datos['nombre'], $datos['descripcion'],
            $datos['categoria'], $datos['precio'], $datos['descuento'] ?? 0,
            $imagen
        ]);
    }

    public static function actualizar($codigo, $datos, $imagen = null) {
        $pdo = conectar();
        if ($imagen) {
            $stmt = $pdo->prepare(
                "UPDATE articulos SET nombre=?, descripcion=?, categoria=?,
                 precio=?, descuento=?, imagen=? WHERE codigo=?"
            );
            return $stmt->execute([
                $datos['nombre'], $datos['descripcion'], $datos['categoria'],
                $datos['precio'], $datos['descuento'] ?? 0, $imagen, $codigo
            ]);
        } else {
            $stmt = $pdo->prepare(
                "UPDATE articulos SET nombre=?, descripcion=?, categoria=?,
                 precio=?, descuento=? WHERE codigo=?"
            );
            return $stmt->execute([
                $datos['nombre'], $datos['descripcion'], $datos['categoria'],
                $datos['precio'], $datos['descuento'] ?? 0, $codigo
            ]);
        }
    }

    public static function altaBaja($codigo, $activo) {
        $pdo = conectar();
        $stmt = $pdo->prepare("UPDATE articulos SET activo=? WHERE codigo=?");
        return $stmt->execute([$activo, $codigo]);
    }
}
