<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../../negocio/Sesion.php';
require_once __DIR__ . '/../../datos/ProductoDAO.php';

$sesion = new Sesion();

if (!$sesion->esAdmin()) {
    header("Location: ../login.php");
    exit;
}

if (!isset($_GET['id'])) {
    echo "ID no especificado.";
    exit;
}

$id = $_GET['id'];

$dao = new ProductoDAO();
$dao->eliminarProducto($id);

header("Location: productos.php");
exit;