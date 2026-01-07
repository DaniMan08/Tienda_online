<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../datos/ProductoDAO.php';

$accion = $_POST['accion'] ?? '';

// DEBUG: ver qué acción llega y qué datos llegan
echo "<h3>DEBUG PRODUCTO CONTROLLER</h3>";
echo "Acción recibida: <strong>" . $accion . "</strong><br><br>";

echo "<pre>";
print_r($_POST);
echo "</pre><br><br>";

$dao = new ProductoDAO();

/* ============================================================
   CREAR PRODUCTO
   ============================================================ */
if ($accion === 'crear') {

    echo "Entrando en ACCIÓN CREAR...<br>";

    $nombre = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];
    $precio = $_POST['precio'];
    $imagen = $_POST['imagen'];
    $stock = $_POST['stock'];

    echo "Insertando producto...<br>";

    $dao->insertarProducto($nombre, $descripcion, $precio, $imagen, $stock);

    echo "Producto insertado. Redirigiendo...<br>";

    header("Location: ../public/admin/productos.php");
    exit;
}

/* ============================================================
   EDITAR PRODUCTO
   ============================================================ */
if ($accion === 'editar') {

    echo "Entrando en ACCIÓN EDITAR...<br>";

    $id = $_POST['id'];
    $nombre = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];
    $precio = $_POST['precio'];
    $imagen = $_POST['imagen'];
    $stock = $_POST['stock'];

    echo "Actualizando producto con ID: $id<br>";

    $dao->actualizarProducto($id, $nombre, $descripcion, $precio, $imagen, $stock);

    echo "Producto actualizado. Redirigiendo...<br>";

    header("Location: ../public/admin/productos.php");
    exit;
}

echo "⚠ ACCIÓN NO RECONOCIDA ⚠";