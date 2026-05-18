<?php
// models/UsuarioModel.php
require_once __DIR__ . '/../config/conectar_bd.php';

class UsuarioModel {

    // Login: busca usuario por email y verifica contraseña
    public static function login($email, $clave) {
        $pdo = conectar();
        $stmt = $pdo->prepare(
            "SELECT * FROM usuarios WHERE email = ? AND activo = 1"
        );
        $stmt->execute([$email]);
        $usuario = $stmt->fetch();

        if ($usuario && password_verify($clave, $usuario['clave'])) {
            return $usuario;
        }
        return false;
    }

    // Registro de nuevo cliente
    public static function registrar($datos) {
        $pdo = conectar();
        // Comprobar si el email ya existe
        $stmt = $pdo->prepare("SELECT dni FROM usuarios WHERE email = ?");
        $stmt->execute([$datos['email']]);
        if ($stmt->fetch()) return false; // email duplicado

        // Comprobar si el DNI ya exite
        $stmt = $pdo->prepare("SELECT dni FROM usuarios WHERE dni = ?");
         $stmt->execute([$datos['dni']]);
        if ($stmt->fetch()) return false; //dni duplicado

        $hash = password_hash($datos['clave'], PASSWORD_DEFAULT);
        $stmt = $pdo->prepare(
            "INSERT INTO usuarios (dni, clave, nombre, apellidos, email, rol, activo)
             VALUES (?, ?, ?, ?, ?, 'cliente', 1)"
        );
        return $stmt->execute([
            $datos['dni'],
            $hash,
            $datos['nombre'],
            $datos['apellidos'],
            $datos['email']
        ]);
    }

    // Obtener usuario por DNI
    public static function getPorDni($dni) {
        $pdo = conectar();
        $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE dni = ?");
        $stmt->execute([$dni]);
        return $stmt->fetch();
    }

    // Actualizar perfil
    public static function actualizarPerfil($dni, $datos) {
        $pdo = conectar();
        $stmt = $pdo->prepare(
            "UPDATE usuarios SET nombre=?, apellidos=?, direccion=?,
             localidad=?, provincia=?, telefono=?, email=?
             WHERE dni=?"
        );
        return $stmt->execute([
            $datos['nombre'], $datos['apellidos'], $datos['direccion'],
            $datos['localidad'], $datos['provincia'], $datos['telefono'],
            $datos['email'], $dni
        ]);
    }

    // Cambiar contraseña
    public static function cambiarClave($dni, $nuevaClave) {
        $pdo = conectar();
        $hash = password_hash($nuevaClave, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("UPDATE usuarios SET clave=? WHERE dni=?");
        return $stmt->execute([$hash, $dni]);
    }

    // --- ADMIN ---
    public static function getTodos($rol = null) {
        $pdo = conectar();
        if ($rol) {
            $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE rol=? ORDER BY nombre");
            $stmt->execute([$rol]);
        } else {
            $stmt = $pdo->prepare("SELECT * FROM usuarios ORDER BY rol, nombre");
            $stmt->execute();
        }
        return $stmt->fetchAll();
    }

    public static function altaBaja($dni, $activo) {
        $pdo = conectar();
        $stmt = $pdo->prepare("UPDATE usuarios SET activo=? WHERE dni=?");
        return $stmt->execute([$activo, $dni]);
    }

    public static function cambiarRol($dni, $rol) {
        $pdo = conectar();
        $stmt = $pdo->prepare("UPDATE usuarios SET rol=? WHERE dni=?");
        return $stmt->execute([$rol, $dni]);
    }
}
