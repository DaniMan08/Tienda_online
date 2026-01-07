<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

require_once __DIR__ . '/../negocio/Sesion.php';

$sesion = new Sesion();
$usuario = $sesion->obtenerUsuario();

if (!$usuario) {
    header("Location: login.php");
    exit;
}

// Asegurar que el carrito existe
if (!isset($_SESSION['carrito']) || empty($_SESSION['carrito'])) {
    echo "<p>Tu carrito está vacío.</p>";
    echo '<p><a href="catalogo.php">Volver al catálogo</a></p>';
    exit;
}

$carrito = $_SESSION['carrito'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Finalizar compra</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<h1>Finalizar compra</h1>

<h2>Resumen del pedido</h2>

<table border="1" cellpadding="5" cellspacing="0">
    <tr>
        <th>Producto</th>
        <th>Precio (€)</th>
        <th>Cantidad</th>
        <th>Subtotal (€)</th>
    </tr>

    <?php
    $total = 0;
    foreach ($carrito as $item):
        $subtotal = $item['precio'] * $item['cantidad'];
        $total += $subtotal;
    ?>
        <tr>
            <td><?php echo htmlspecialchars($item['nombre']); ?></td>
            <td><?php echo number_format($item['precio'], 2); ?></td>
            <td><?php echo $item['cantidad']; ?></td>
            <td><?php echo number_format($subtotal, 2); ?></td>
        </tr>
    <?php endforeach; ?>

    <tr>
        <td colspan="3" align="right"><strong>Total:</strong></td>
        <td><strong><?php echo number_format($total, 2); ?> €</strong></td>
    </tr>
</table>

<br>

<h2>Datos de envío</h2>

<form action="../negocio/PedidoController.php" method="POST">
    <input type="hidden" name="accion" value="crear_pedido">

    <label>Nombre completo:</label><br>
    <input type="text" name="nombre" required><br><br>

    <label>Dirección:</label><br>
    <input type="text" name="direccion" required><br><br>

    <label>Ciudad:</label><br>
    <input type="text" name="ciudad" required><br><br>

    <label>Código postal:</label><br>
    <input type="text" name="cp" required><br><br>

    <button type="submit">Confirmar pedido</button>
</form>

<br>
<a href="carrito.php">Volver al carrito</a>

</body>
</html>