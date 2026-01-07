<?php

class Sesion {

    public function __construct() {
        // Iniciar sesión solo si no está iniciada
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function iniciarSesion($usuario) {
        $_SESSION['usuario'] = $usuario;
    }

    public function cerrarSesion() {
        session_destroy();
    }

    public function obtenerUsuario() {
        return $_SESSION['usuario'] ?? null;
    }

    public function esAdmin() {
        return isset($_SESSION['usuario']) && $_SESSION['usuario']['rol'] === 'admin';
    }
}