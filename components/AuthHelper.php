<?php
/**
 * AuthHelper - Helper de verificación de roles
 * 
 * Funciones para verificar permisos según el rol del usuario
 * Asume que el usuario ya está autenticado
 */

/**
 * Verifica si el usuario actual puede editar evaluaciones
 * 
 * @return bool true si puede editar (admin o juez), false si es auditor (solo lectura)
 */
function puedeEditar()
{
    if (!isset($_SESSION["user"]["role"])) {
        return false;
    }
    
    $userRole = $_SESSION["user"]["role"];
    return $userRole !== ROLE_AUDITOR;
}

/**
 * Verifica si el usuario actual es administrador
 * 
 * @return bool true si es admin
 */
function isAdmin()
{
    if (!isset($_SESSION["user"]["role"])) {
        return false;
    }
    
    $userRole = $_SESSION["user"]["role"];
    return $userRole === ROLE_ADMIN;
}

/**
 * Verifica si el usuario actual es auditor
 * 
 * @return bool true si es auditor
 */
function isAuditor()
{
    if (!isset($_SESSION["user"]["role"])) {
        return false;
    }
    
    $userRole = $_SESSION["user"]["role"];
    return $userRole === ROLE_AUDITOR;
}

/**
 * Verifica si el usuario tiene un rol específico
 * 
 * @param int $requiredRole El rol requerido (ROLE_ADMIN, ROLE_JUEZ, ROLE_AUDITOR)
 * @return bool true si tiene el rol
 */
function hasRole($requiredRole)
{
    if (!isset($_SESSION["user"]["role"])) {
        return false;
    }
    
    return $_SESSION["user"]["role"] === $requiredRole;
}

/**
 * Verifica si el usuario tiene uno de los roles especificados
 * 
 * @param array $allowedRoles Array de roles permitidos
 * @return bool true si tiene alguno de los roles
 */
function hasAnyRole($allowedRoles)
{
    if (!isset($_SESSION["user"]["role"])) {
        return false;
    }
    
    return in_array($_SESSION["user"]["role"], $allowedRoles);
}