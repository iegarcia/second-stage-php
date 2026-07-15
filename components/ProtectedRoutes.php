<?php
/**
 * ProtectedRoutes - Protección de rutas autenticadas
 * 
 * Funciones para verificar autenticación y redirigir al login
 */

/**
 * Verifica si el usuario está logueado
 * 
 * @return bool true si hay usuario en sesión
 */
function isLoggedIn()
{
    return isset($_SESSION["user"]);
}

/**
 * Verifica si el usuario está logueado. Si no, redirige al login
 * 
 * @return void (redirige si no está logueado)
 */
function requireAuth()
{
    if (!isLoggedIn()) {
        header("Location: " . BASE_URL . "?route=signin");
        exit();
    }
}

/**
 * Protege rutas que requieren autenticación
 * Incluye la página solo si el usuario está logueado
 * 
 * @param string $page La página a incluir si está autorizado
 * @return void
 */
function ProtectedRoutes($page)
{
    requireAuth();
    include $page;
}