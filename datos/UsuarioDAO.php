<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/Conexion.php';

class UsuarioDAO {

    public function insertarUsuario($nombre, $email, $password) {
        $conexion = Conexion::conectar();

        $sql = "INSERT INTO usuarios (nombre, email, contraseña, rol)
                VALUES (:nombre, :email, :password, 'cliente')";

        $stmt = $conexion->prepare($sql);
        $stmt->bindParam(':nombre', $nombre);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':password', $password);

        return $stmt->execute();
    }

    public function obtenerUsuarioPorEmail($email) {
        $conexion = Conexion::conectar();

        $sql = "SELECT * FROM usuarios WHERE email = :email";
        $stmt = $conexion->prepare($sql);
        $stmt->bindParam(':email', $email);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function verificarCredenciales($email, $password) {
        $usuario = $this->obtenerUsuarioPorEmail($email);

        if ($usuario && password_verify($password, $usuario['contraseña'])) {
            return $usuario;
        }

        return false;
    }
}