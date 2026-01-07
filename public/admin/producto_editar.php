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

// Comprobar si viene el ID por GET
if (!isset($_GET['id'])) {
    echo "ID de producto no especificado.";
    exit;
}

$id = $_GET['id'];

$dao = new ProductoDAO();
$producto = $dao->obtenerPorId($id);

if (!$producto) {
    echo "Producto no encontrado.";
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar producto</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<h1>Editar producto</h1>

<form action="../../negocio/ProductoController.php" method="POST">
    <input type="hidden" name="accion" value="editar">
    <input type="hidden" name="id" value="<?php echo $producto['id']; ?>">

    <label>Nombre:</label><br>
    <input type="text" name="nombre" value="<?php echo htmlspecialchars($producto['nombre']); ?>" required><br><br>

    <label>Descripción:</label><br>
    <textarea name="descripcion"><?php echo htmlspecialchars($producto['descripcion']); ?></textarea><br><br>

    <label>Precio (€):</label><br>
    <input type="number" step="0.01" name="precio" value="<?php echo $producto['precio']; ?>" required><br><br>

    <label>Imagen (URL o ruta):</label><br>
    <input type="text" name="imagen" value="<?php echo htmlspecialchars($producto['imagen']); ?>"><br><br>

    <label>Stock:</label><br>
    <input type="number" name="stock" value="<?php echo $producto['stock']; ?>" required><br><br>

    <button type="submit">Guardar cambios</button>
</form>

<p><a href="productos.php">Volver</a></p>

</body>
</html>