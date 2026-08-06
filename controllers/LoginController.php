<?php
require_once __DIR__ . '/../components/ProtectedRoutes.php';
require_once __DIR__ . '/../models/Usuario.php';
require_once __DIR__ . '/../services/db.php';

/**
 * Controller específico para el flujo de login.
 *
 * @param array $postData Datos enviados por POST
 * @return array Array con keys: success, redirect, message
 */
function procesarLogin($postData = [])
{
    if (isLoggedIn()) {
        return [
            'success' => true,
            'redirect' => APP_URL . 'home',
            'message' => '',
        ];
    }

    $email = trim($postData['email'] ?? '');
    $password = $postData['password'] ?? '';

    $usuario = Usuario::validarLogin($email, $password);

    if ($usuario) {
        $_SESSION['user'] = $usuario;

        // Si es primer login, redirigir a cambiar contraseña
        if ($usuario['primer_login'] === 1) {
            return [
                'success' => true,
                'redirect' => APP_URL . 'cambiar-clave',
                'message' => '',
            ];
        }

        return [
            'success' => true,
            'redirect' => APP_URL . 'home',
            'message' => '',
        ];
    }

    return [
        'success' => false,
        'redirect' => null,
        'message' => 'Correo o contraseña inválidos.',
    ];
}
