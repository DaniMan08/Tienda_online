<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../negocio/Sesion.php';

$sesion = new Sesion();
$usuario = $sesion->obtenerUsuario();

if (!$usuario) {
    header("Location: login.php");
    exit;
}

$pedidoId = $_GET['id'] ?? null;

if (!$pedidoId) {
    echo "No se ha encontrado el número de pedido.";
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Pedido confirmado</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<h1>¡Gracias por tu compra!</h1>

<p>Tu pedido ha sido procesado correctamente.</p>

<p><strong>Número de pedido:</strong> <?php echo htmlspecialchars($pedidoId); ?></p>

<br>

<a href="catalogo.php">Volver al catálogo</a><br><br>

<a href="index.php">Ir al inicio</a>

</body>
</html>