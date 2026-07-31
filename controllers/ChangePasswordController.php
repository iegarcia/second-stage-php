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

    $passwordActual    = $postData['password_actual'] ?? '';
    $passwordNueva     = $postData['password_nueva'] ?? '';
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

    $stmt = $pdo->prepare("SELECT id, password_encrypted, nonce, `key`
                          FROM " . db_table_prefix() . "second_stage_usuarios
                          WHERE email = :email LIMIT 1");
    $stmt->execute([':email' => $email]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$usuario) {
        return ['success' => false, 'message' => 'Usuario no encontrado.'];
    }

    // Verificar contraseña actual: decifrar con sodium y comparar
    $plainActual = passwordDecrypt(
        $usuario['password_encrypted'],
        $usuario['nonce'],
        $usuario['key']
    );

    if ($plainActual === false || !hash_equals($plainActual, $passwordActual)) {
        return ['success' => false, 'message' => 'La contraseña actual es incorrecta.'];
    }

    // Guardar nueva contraseña re-encriptada (con nonce nuevo)
    Usuario::cambiarPassword((int) $usuario['id'], $passwordNueva);

    // Marcar primer_login = 0
    $stmt = $pdo->prepare("UPDATE " . db_table_prefix() . "second_stage_usuarios
                          SET primer_login = 0
                          WHERE id = :id");
    $stmt->execute([':id' => $usuario['id']]);

    // Limpiar sesión del usuario para forzar nuevo login
    unset($_SESSION['user']);

    return ['success' => true, 'message' => 'Contraseña cambiada correctamente. Serás redirigido al login.'];
}
