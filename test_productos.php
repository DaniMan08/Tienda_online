<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/datos/ProductoDAO.php';

$dao = new ProductoDAO();

$productos = $dao->obtenerTodos();

echo "<pre>";
print_r($productos);
echo "</pre>";