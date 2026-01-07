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

$daoProductos = new ProductoDAO();
$productos = $daoProductos->obtenerTodos();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel de administración - Productos</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<h1>Panel de administración - Productos</h1>

<p><a href="producto_nuevo.php">Crear nuevo producto</a></p>

<h2>Listado de productos</h2>

<?php if (empty($productos)): ?>
    <p>No hay productos todavía.</p>
<?php else: ?>
    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Precio (€)</th>
            <th>Stock</th>
            <th>Imagen</th>
            <th>Editar</th>
            <th>Eliminar</th>
        </tr>

        <?php foreach ($productos as $producto): ?>
            <tr>
                <td><?php echo $producto['id']; ?></td>
                <td><?php echo htmlspecialchars($producto['nombre']); ?></td>
                <td><?php echo $producto['precio']; ?></td>
                <td><?php echo $producto['stock']; ?></td>

                <!-- Mostrar imagen -->
                <td>
                    <?php if (!empty($producto['imagen'])): ?>
                        <img src="../<?php echo $producto['imagen']; ?>" width="80">
                    <?php endif; ?>
                </td>

                <!-- Botón Editar -->
                <td>
                    <a href="producto_editar.php?id=<?php echo $producto['id']; ?>">Editar</a>
                </td>

                <!-- Botón Eliminar -->
                <td>
                    <a href="producto_eliminar.php?id=<?php echo $producto['id']; ?>"
                       onclick="return confirm('¿Seguro que quieres eliminar este producto?');">
                        Eliminar
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>

<p><a href="../index.php">Atrás</a></p>

</body>
</html>