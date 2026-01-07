<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start(); // Iniciar sesión solo una vez

require_once __DIR__ . '/../negocio/Sesion.php';

$sesion = new Sesion();
$usuario = $sesion->obtenerUsuario();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tienda Online</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<h1>Tienda Online</h1>

<?php if ($usuario): ?>
    <p>Bienvenido, <?php echo htmlspecialchars($usuario['nombre']); ?></p>

    <p><a href="catalogo.php">Entrar al catálogo</a></p>
    <p><a href="carrito.php">Ver carrito</a></p>

    <?php if ($sesion->esAdmin()): ?>
        <p><a href="admin/productos.php">Panel de administración</a></p>
    <?php endif; ?>

    <p><a href="logout.php">Cerrar sesión</a></p>

<?php else: ?>
    <p><a href="login.php">Iniciar sesión</a></p>
<?php endif; ?>

</body>
</html>