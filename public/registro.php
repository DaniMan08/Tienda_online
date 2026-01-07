<?php
// Mostrar errores
error_reporting(E_ALL);
ini_set('display_errors', 1);
?><!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<h1>Registro de usuario</h1>

<form action="../negocio/UsuarioController.php" method="POST">
    <input type="hidden" name="accion" value="registrar">

    <label>Nombre:</label>
    <input type="text" name="nombre" required><br><br>

    <label>Email:</label>
    <input type="email" name="email" required><br><br>

    <label>Contraseña:</label>
    <input type="password" name="password" required><br><br>

    <button type="submit">Registrarse</button>
</form>

</body>
</html>