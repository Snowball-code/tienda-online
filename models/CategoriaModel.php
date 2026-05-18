<?php
// models/CategoriaModel.php
require_once __DIR__ . '/../config/conectar_bd.php';

class CategoriaModel {

    public static function getTodas($soloActivas = false) {
        $pdo = conectar();
        $sql = "SELECT c.*, p.nombre AS nombre_padre
                FROM categorias c
                LEFT JOIN categorias p ON c.codCategoriaPadre = p.codigo";
        if ($soloActivas) $sql .= " WHERE c.activo = 1";
        $sql .= " ORDER BY c.codCategoriaPadre IS NULL DESC, c.nombre";
        $stmt = $pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public static function getPorCodigo($codigo) {
        $pdo = conectar();
        $stmt = $pdo->prepare("SELECT * FROM categorias WHERE codigo=?");
        $stmt->execute([$codigo]);
        return $stmt->fetch();
    }

    public static function insertar($datos) {
        $pdo = conectar();
        $padre = !empty($datos['codCategoriaPadre']) ? $datos['codCategoriaPadre'] : null;
        $stmt = $pdo->prepare(
            "INSERT INTO categorias (nombre, activo, codCategoriaPadre) VALUES (?, 1, ?)"
        );
        return $stmt->execute([$datos['nombre'], $padre]);
    }

    public static function actualizar($codigo, $datos) {
        $pdo = conectar();
        $padre = !empty($datos['codCategoriaPadre']) ? $datos['codCategoriaPadre'] : null;
        $stmt = $pdo->prepare(
            "UPDATE categorias SET nombre=?, codCategoriaPadre=? WHERE codigo=?"
        );
        return $stmt->execute([$datos['nombre'], $padre, $codigo]);
    }

    public static function altaBaja($codigo, $activo) {
        $pdo = conectar();
        $stmt = $pdo->prepare("UPDATE categorias SET activo=? WHERE codigo=?");
        return $stmt->execute([$activo, $codigo]);
    }
}
