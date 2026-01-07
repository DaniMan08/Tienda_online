<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/Conexion.php';

class ProductoDAO {

    public function obtenerTodos() {
        $conexion = Conexion::conectar();

        $sql = "SELECT * FROM productos";
        $stmt = $conexion->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function insertarProducto($nombre, $descripcion, $precio, $imagen, $stock) {
        $conexion = Conexion::conectar();

        $sql = "INSERT INTO productos (nombre, descripcion, precio, imagen, stock)
                VALUES (:nombre, :descripcion, :precio, :imagen, :stock)";

        $stmt = $conexion->prepare($sql);
        $stmt->bindParam(':nombre', $nombre);
        $stmt->bindParam(':descripcion', $descripcion);
        $stmt->bindParam(':precio', $precio);
        $stmt->bindParam(':imagen', $imagen);
        $stmt->bindParam(':stock', $stock);

        return $stmt->execute();
    }

    public function obtenerPorId($id) {
        $conexion = Conexion::conectar();

        $sql = "SELECT * FROM productos WHERE id = :id";
        $stmt = $conexion->prepare($sql);
        $stmt->bindParam(':id', $id);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function actualizarProducto($id, $nombre, $descripcion, $precio, $imagen, $stock) {
        $conexion = Conexion::conectar();

        $sql = "UPDATE productos
                SET nombre = :nombre,
                    descripcion = :descripcion,
                    precio = :precio,
                    imagen = :imagen,
                    stock = :stock
                WHERE id = :id";

        $stmt = $conexion->prepare($sql);
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':nombre', $nombre);
        $stmt->bindParam(':descripcion', $descripcion);
        $stmt->bindParam(':precio', $precio);
        $stmt->bindParam(':imagen', $imagen);
        $stmt->bindParam(':stock', $stock);

        return $stmt->execute();
    }

    public function eliminarProducto($id) {
        $conexion = Conexion::conectar();

        $sql = "DELETE FROM productos WHERE id = :id";
        $stmt = $conexion->prepare($sql);
        $stmt->bindParam(':id', $id);

        return $stmt->execute();
    }
}
