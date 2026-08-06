<?php

/**
 * ProtectedRoutes - Proteccion de rutas autenticadas
 *
 * Funciones para verificar autenticacion y redirigir al login
 */

require_once __DIR__ . '/../models/Usuario.php';

/**
 * Verifica si el usuario esta logueado
 *
 * @return bool true si hay usuario en sesion
 */
function isLoggedIn()
{
    return isset($_SESSION["user"]);
}

/**
 * Refresca los datos del usuario en sesion desde la BD.
 * Se ejecuta en cada request autenticado para mantener la sesion sincronizada
 * con cambios hechos por el admin (categorias, rol, etc.).
 *
 * @return void
 */
function refreshSessionUser()
{
    if (! isLoggedIn()) {
        return;
    }

    $email = $_SESSION['user']['email'] ?? null;
    if (! $email) {
        return;
    }

    $usuario = Usuario::obtenerPorEmail($email);
    if (! $usuario) {
        return;
    }

    $_SESSION['user'] = [
        'name'         => $usuario['nombre'],
        'email'        => $usuario['email'],
        'role'         => (int) $usuario['rol'],
        'categories'   => $usuario['categorias'],
        'primer_login' => (int) $usuario['primer_login'],
    ];
}

/**
 * Verifica si el usuario esta logueado. Si no, redirige al login.
 * Ademas refresca los datos del usuario en sesion desde la BD.
 *
 * @return void (redirige si no esta logueado)
 */
function requireAuth()
{
    if (!isLoggedIn()) {
        header("Location: " . APP_URL . "login");
        exit();
    }
    refreshSessionUser();
}

/**
 * Protege rutas que requieren autenticacion
 * Incluye la pagina solo si el usuario esta autorizado
 *
 * @param string $page La pagina a incluir si esta autorizado
 * @return void
 */
function ProtectedRoutes($page)
{
    requireAuth();
    include $page;
}
