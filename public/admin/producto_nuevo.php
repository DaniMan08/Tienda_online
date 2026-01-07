<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../../negocio/Sesion.php';

$sesion = new Sesion();

if (!$sesion->esAdmin()) {
    header("Location: ../login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nuevo producto</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<h1>Crear nuevo producto</h1>

<form action="../../negocio/ProductoController.php" method="POST">
    <input type="hidden" name="accion" value="crear">

    <label>Nombre:</label><br>
    <input type="text" name="nombre" required><br><br>

    <label>Descripción:</label><br>
    <textarea name="descripcion"></textarea><br><br>

    <label>Precio (€):</label><br>
    <input type="number" step="0.01" name="precio" required><br><br>

    <label>Imagen (URL o nombre de archivo):</label><br>
    <input type="text" name="imagen"><br><br>

    <label>Stock:</label><br>
    <input type="number" name="stock" required><br><br>

    <button type="submit">Guardar producto</button>
</form>

<p><a href="productos.php">Volver</a></p>

</body>
</html>