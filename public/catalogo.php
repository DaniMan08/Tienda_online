<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../negocio/Sesion.php';
require_once __DIR__ . '/../datos/ProductoDAO.php';

$sesion = new Sesion();
$usuario = $sesion->obtenerUsuario();

if (!$usuario) {
    header("Location: login.php");
    exit;
}

$dao = new ProductoDAO();
$productos = $dao->obtenerTodos();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Catálogo</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<h1>Bienvenido al catálogo, <?php echo htmlspecialchars($usuario['nombre']); ?></h1>

<p><a href="carrito.php">Ver carrito</a></p>

<h2>Productos disponibles</h2>

<?php if (empty($productos)): ?>
    <p>No hay productos disponibles.</p>
<?php else: ?>

    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>Imagen</th>
            <th>Nombre</th>
            <th>Precio (€)</th>
            <th>Añadir al carrito</th>
        </tr>

        <?php foreach ($productos as $producto): ?>

            <?php
            // Convertir la ruta absoluta guardada en BD a una ruta web válida
            // Ejemplo: Tienda_online/public/img/calcetines.png → img/calcetines.png
            $rutaImagen = $producto['imagen'];

            // Buscar la parte "/public/"
            $pos = strpos($rutaImagen, "public/");

            if ($pos !== false) {
                // Extraer solo lo que viene después de "public/"
                $rutaWeb = substr($rutaImagen, $pos + strlen("public/"));
            } else {
                // Si no contiene "public/", usar la ruta tal cual
                $rutaWeb = $rutaImagen;
            }
            ?>

            <tr>
                <td>
                    <?php if (!empty($rutaWeb)): ?>
                        <img src="<?php echo $rutaWeb; ?>" width="80">
                    <?php endif; ?>
                </td>

                <td><?php echo htmlspecialchars($producto['nombre']); ?></td>
                <td><?php echo number_format($producto['precio'], 2); ?> €</td>

                <td>
                    <a href="../negocio/CarritoController.php?accion=agregar&id=<?php echo $producto['id']; ?>">
                        Añadir al carrito
                    </a>
                </td>
            </tr>

        <?php endforeach; ?>

    </table>

<?php endif; ?>

<br>
<a href="index.php">Volver</a>

</body>
</html>