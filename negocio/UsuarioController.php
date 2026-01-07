<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../datos/UsuarioDAO.php';
require_once __DIR__ . '/Sesion.php';

$accion = $_POST['accion'] ?? '';

$dao = new UsuarioDAO();
$sesion = new Sesion();

/* ============================================================
   REGISTRO DE USUARIO
   ============================================================ */
if ($accion === 'registrar') {

    $nombre = $_POST['nombre'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Comprobar si el email ya existe
    if ($dao->obtenerUsuarioPorEmail($email)) {
        echo "El email ya está registrado";
        exit;
    }

    // Insertar usuario
    $dao->insertarUsuario($nombre, $email, $password);

    // Redirigir a login
    header("Location: ../public/login.php");
    exit;
}

/* ============================================================
   LOGIN DE USUARIO
   ============================================================ */
if ($accion === 'login') {

    $email = $_POST['email'];
    $password = $_POST['password'];

    $usuario = $dao->verificarCredenciales($email, $password);

    if ($usuario) {

        // Iniciar sesión
        $sesion->iniciarSesion($usuario);

        // Redirigir SIEMPRE a index.php
        header("Location: ../public/index.php");
        exit;

    } else {
        echo "Credenciales incorrectas";
        exit;
    }
}

echo "Acción no válida.";
exit;