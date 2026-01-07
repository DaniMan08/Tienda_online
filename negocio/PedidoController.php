<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

require_once __DIR__ . '/../negocio/Sesion.php';
require_once __DIR__ . '/../datos/Conexion.php';

$sesion = new Sesion();
$usuario = $sesion->obtenerUsuario();

if (!$usuario) {
    header("Location: ../public/login.php");
    exit;
}

$accion = $_POST['accion'] ?? '';

if ($accion !== 'crear_pedido') {
    echo "Acción no válida.";
    exit;
}

// Verificar carrito
if (!isset($_SESSION['carrito']) || empty($_SESSION['carrito'])) {
    echo "El carrito está vacío.";
    exit;
}

$carrito = $_SESSION['carrito'];

// Datos del formulario
$nombre = $_POST['nombre'];
$direccion = $_POST['direccion'];
$ciudad = $_POST['ciudad'];
$cp = $_POST['cp'];

// Calcular total
$total = 0;
foreach ($carrito as $item) {
    $total += $item['precio'] * $item['cantidad'];
}

try {
    $conexion = Conexion::conectar();
    $conexion->beginTransaction();

    // Insertar pedido
    $sqlPedido = "INSERT INTO pedidos (usuario_id, nombre, direccion, ciudad, cp, total)
                  VALUES (:usuario_id, :nombre, :direccion, :ciudad, :cp, :total)";
    $stmt = $conexion->prepare($sqlPedido);
    $stmt->bindParam(':usuario_id', $usuario['id']);
    $stmt->bindParam(':nombre', $nombre);
    $stmt->bindParam(':direccion', $direccion);
    $stmt->bindParam(':ciudad', $ciudad);
    $stmt->bindParam(':cp', $cp);
    $stmt->bindParam(':total', $total);
    $stmt->execute();

    $pedidoId = $conexion->lastInsertId();

    // Insertar detalles
    $sqlDetalle = "INSERT INTO pedido_detalles (pedido_id, producto_id, cantidad, precio)
                   VALUES (:pedido_id, :producto_id, :cantidad, :precio)";
    $stmtDetalle = $conexion->prepare($sqlDetalle);

    foreach ($carrito as $item) {
        $stmtDetalle->bindParam(':pedido_id', $pedidoId);
        $stmtDetalle->bindParam(':producto_id', $item['id']);
        $stmtDetalle->bindParam(':cantidad', $item['cantidad']);
        $stmtDetalle->bindParam(':precio', $item['precio']);
        $stmtDetalle->execute();
    }

    // Confirmar transacción
    $conexion->commit();

    // Vaciar carrito
    $_SESSION['carrito'] = [];

    // Redirigir a confirmación
    header("Location: ../public/pedido_confirmado.php?id=$pedidoId");
    exit;

} catch (Exception $e) {
    $conexion->rollBack();
    echo "Error al procesar el pedido: " . $e->getMessage();
    exit;
}