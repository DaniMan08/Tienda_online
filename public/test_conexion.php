<?php
require_once __DIR__ . '/../datos/Conexion.php';

try {
    $db = Conexion::conectar();
    echo "Conexión correcta";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}