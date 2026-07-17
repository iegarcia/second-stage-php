<?php
require_once __DIR__ . '/../components/ProtectedRoutes.php';
require_once __DIR__ . '/../models/Usuario.php';
require_once __DIR__ . '/../services/db.php';

/**
 * Procesa el cambio de contraseña
 * 
 * @param array $postData Datos del formulario
 * @return array Array con keys: success, message
 */
function procesarCambioPassword($postData = [])
{
    if (!isLoggedIn()) {
        return ['success' => false, 'message' => 'Debes estar logueado.'];
    }

    $passwordActual  = $postData['password_actual'] ?? '';
    $passwordNueva   = $postData['password_nueva'] ?? '';
    $passwordConfirmar = $postData['password_confirmar'] ?? '';

    // Validar campos vacíos
    if (empty($passwordActual) || empty($passwordNueva) || empty($passwordConfirmar)) {
        return ['success' => false, 'message' => 'Todos los campos son requeridos.'];
    }

    // Validar que coincidan
    if ($passwordNueva !== $passwordConfirmar) {
        return ['success' => false, 'message' => 'Las contraseñas nuevas no coinciden.'];
    }

    // Validar longitud mínima
    if (strlen($passwordNueva) < 8) {
        return ['success' => false, 'message' => 'La contraseña nueva debe tener al menos 8 caracteres.'];
    }

    // Validar contraseña actual contra BD
    global $pdo;
    $email = $_SESSION['user']['email'];
    
    $stmt = $pdo->prepare("SELECT password_hash FROM wp_second_stage_usuarios WHERE email = :email LIMIT 1");
    $stmt->execute([':email' => $email]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$usuario) {
        return ['success' => false, 'message' => 'Usuario no encontrado.'];
    }

    // Verificar contraseña actual (soporta bcrypt y plain text)
    $passwordOk = false;
    if (strlen($usuario['password_hash']) == 60 && password_verify($passwordActual, $usuario['password_hash'])) {
        $passwordOk = true;
    } elseif ($usuario['password_hash'] === $passwordActual) {
        $passwordOk = true;
    }

    if (!$passwordOk) {
        return ['success' => false, 'message' => 'La contraseña actual es incorrecta.'];
    }

    // Guardar nueva contraseña hasheada
    $nuevoHash = password_hash($passwordNueva, PASSWORD_BCRYPT);
    
    $stmt = $pdo->prepare("UPDATE wp_second_stage_usuarios 
                           SET password_hash = :password_hash, 
                               primer_login = 0 
                           WHERE email = :email");
    $stmt->execute([
        ':password_hash' => $nuevoHash,
        ':email' => $email
    ]);

    // Limpiar sesión del usuario para forzar nuevo login
    unset($_SESSION['user']);

    return ['success' => true, 'message' => 'Contraseña cambiada correctamente. Serás redirigido al login.'];
}