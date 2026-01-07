<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

require_once __DIR__ . '/../datos/ProductoDAO.php';

$accion = $_GET['accion'] ?? $_POST['accion'] ?? '';
$id = $_GET['id'] ?? $_POST['id'] ?? null;

$dao = new ProductoDAO();

// Asegurar que el carrito existe
if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = [];
}

/* ============================================================
   AGREGAR PRODUCTO
   ============================================================ */
if ($accion === 'agregar' && $id !== null) {

    $producto = $dao->obtenerPorId($id);

    if ($producto) {
        if (isset($_SESSION['carrito'][$id])) {
            $_SESSION['carrito'][$id]['cantidad']++;
        } else {
            $_SESSION['carrito'][$id] = [
                'id' => $producto['id'],
                'nombre' => $producto['nombre'],
                'precio' => $producto['precio'],
                'cantidad' => 1
            ];
        }
    }

    header("Location: ../public/carrito.php");
    exit;
}

/* ============================================================
   ACTUALIZAR CANTIDADES
   ============================================================ */
if ($accion === 'actualizar') {

    if (isset($_POST['cantidades'])) {
        foreach ($_POST['cantidades'] as $idProducto => $cantidad) {
            if ($cantidad <= 0) {
                unset($_SESSION['carrito'][$idProducto]);
            } else {
                $_SESSION['carrito'][$idProducto]['cantidad'] = $cantidad;
            }
        }
    }

    header("Location: ../public/carrito.php");
    exit;
}

/* ============================================================
   ELIMINAR PRODUCTO
   ============================================================ */
if ($accion === 'eliminar' && $id !== null) {

    unset($_SESSION['carrito'][$id]);

    header("Location: ../public/carrito.php");
    exit;
}

/* ============================================================
   VACIAR CARRITO
   ============================================================ */
if ($accion === 'vaciar') {

    $_SESSION['carrito'] = [];

    header("Location: ../public/carrito.php");
    exit;
}

echo "Acción no válida.";