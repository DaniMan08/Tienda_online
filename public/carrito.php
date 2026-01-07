<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

// Asegurar que el carrito existe
if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = [];
}

$carrito = $_SESSION['carrito'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Carrito de compra</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<h1>Carrito de compra</h1>

<?php if (empty($carrito)): ?>

    <p>Tu carrito está vacío.</p>
    <p><a href="catalogo.php">Volver al catálogo</a></p>

<?php else: ?>

    <form action="../negocio/CarritoController.php" method="POST">
        <input type="hidden" name="accion" value="actualizar">

        <table border="1" cellpadding="5" cellspacing="0">
            <tr>
                <th>Producto</th>
                <th>Precio (€)</th>
                <th>Cantidad</th>
                <th>Subtotal (€)</th>
                <th>Eliminar</th>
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

                    <td>
                        <input type="number" name="cantidades[<?php echo $item['id']; ?>]"
                               value="<?php echo $item['cantidad']; ?>" min="1">
                    </td>

                    <td><?php echo number_format($subtotal, 2); ?></td>

                    <td>
                        <a href="../negocio/CarritoController.php?accion=eliminar&id=<?php echo $item['id']; ?>">
                            Eliminar
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>

            <tr>
                <td colspan="3" align="right"><strong>Total:</strong></td>
                <td colspan="2"><strong><?php echo number_format($total, 2); ?> €</strong></td>
            </tr>
        </table>

        <br>

        <button type="submit">Actualizar cantidades</button>
    </form>

    <br>

    <a href="../negocio/CarritoController.php?accion=vaciar"
       onclick="return confirm('¿Seguro que quieres vaciar el carrito?');">
        Vaciar carrito
    </a>

    <br><br>

    <a href="catalogo.php">Seguir comprando</a>

    <br><br>

    <!-- BOTÓN NUEVO: FINALIZAR COMPRA -->
    <a href="checkout.php"><strong>Finalizar compra</strong></a>

<?php endif; ?>

</body>
</html>