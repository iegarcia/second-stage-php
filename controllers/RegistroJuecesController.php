<?php
require_once __DIR__ . '/../models/Usuario.php';
require_once __DIR__ . '/../components/AuthHelper.php';
require_once __DIR__ . '/../helpers/functions.php';
require_once __DIR__ . '/../services/EmailService.php';

/**
 * Enruta la acción del formulario de alta/edición de usuarios al handler correspondiente.
 *
 * @param array $postData Datos del formulario ($_POST).
 * @return array Resultado con 'success' bool y 'message' string.
 */
function procesarRegistroUsuario($postData)
{
    $action = $postData['action'] ?? '';

    switch ($action) {
        case 'crear':
            return crearUsuario($postData);
        case 'actualizar':
            return actualizarUsuario($postData);
        case 'eliminar':
            return eliminarUsuario($postData);
        case 'reset-password':
            return resetearPassword($postData);
        default:
            return [
                'success' => false,
                'message' => 'Acción desconocida.',
            ];
    }
}

/**
 * Guarda un mensaje flash en la sesión para mostrar después del redirect.
 *
 * @param string $type 'success' o 'error'
 * @param string $message Mensaje a mostrar
 */
function setFlash($type, $message)
{
    $_SESSION['flash'] = [
        'type'    => $type,
        'message' => $message,
    ];
}

/**
 * Crea un usuario en la BD, valida datos y envía mail de credenciales (si no es admin).
 *
 * @param array $postData Datos del formulario (nombre, email, password, rol, categorias).
 * @return array Resultado con 'success' bool y 'message' string.
 */
function crearUsuario($postData)
{
    $nombre      = trim($postData['nombre'] ?? '');
    $email       = trim($postData['email'] ?? '');
    $password    = $postData['password'] ?? '';
    $rol         = (int) ($postData['rol'] ?? ROLE_JUEZ);
    $categorias  = $postData['categorias'] ?? [];

    if ($nombre === '' || $email === '' || $password === '') {
        return ['success' => false, 'message' => 'Nombre, email y contraseña son obligatorios.'];
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return ['success' => false, 'message' => 'El email no es válido.'];
    }

    if (strlen($password) < 6) {
        return ['success' => false, 'message' => 'La contraseña debe tener al menos 6 caracteres.'];
    }

    if (!in_array($rol, [ROLE_ADMIN, ROLE_JUEZ, ROLE_AUDITOR], true)) {
        return ['success' => false, 'message' => 'Rol inválido.'];
    }

    if (!is_array($categorias)) {
        $categorias = [];
    }

    $ok = Usuario::crear($nombre, $email, $password, $rol, $categorias);

    if (!$ok) {
        return ['success' => false, 'message' => 'No se pudo crear el usuario (el email podría estar duplicado).'];
    }

    // Enviar mail con credenciales si NO es admin
    $mailEnviado = true;
    if ((int) $rol !== ROLE_ADMIN) {
        $mailEnviado = enviarMailCredenciales($nombre, $email, $password, roleToMailString($rol));
    }

    if ($mailEnviado) {
        setFlash('success', 'Usuario creado correctamente. Mail enviado a ' . $email . '.');
        return ['success' => true, 'message' => 'Usuario creado correctamente. Mail enviado.'];
    }

    setFlash('warning', 'Usuario creado correctamente pero no se pudo enviar el mail (el servicio podría estar en mantenimiento).');
    return ['success' => true, 'message' => 'Usuario creado pero mail no enviado.'];
}

/**
 * Actualiza los datos de un usuario existente en la BD.
 *
 * Si se marca "reenviar_mail", obtiene la contraseña actual (desencriptada)
 * y reenvía el mail de credenciales.
 *
 * @param array $postData Datos del formulario (id, nombre, email, rol, categorias).
 * @return array Resultado con 'success' bool y 'message' string.
 */
function actualizarUsuario($postData)
{
    $id         = (int) ($postData['id'] ?? 0);
    $nombre     = trim($postData['nombre'] ?? '');
    $email      = trim($postData['email'] ?? '');
    $rol        = (int) ($postData['rol'] ?? ROLE_JUEZ);
    $categorias = $postData['categorias'] ?? [];

    if ($id <= 0 || $nombre === '' || $email === '') {
        return ['success' => false, 'message' => 'Datos incompletos.'];
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return ['success' => false, 'message' => 'El email no es válido.'];
    }

    if (!in_array($rol, [ROLE_ADMIN, ROLE_JUEZ, ROLE_AUDITOR], true)) {
        return ['success' => false, 'message' => 'Rol inválido.'];
    }

    if (!is_array($categorias)) {
        $categorias = [];
    }

    $ok = Usuario::actualizar($id, $nombre, $email, $rol, $categorias);

    if (!$ok) {
        return ['success' => false, 'message' => 'No se pudo actualizar (el email podría estar duplicado).'];
    }

    // Si tildaron "Reenviar mail de notificación", obtener la clave
    // actual de la BD (desencriptada) y enviar el mail.
    if (!empty($postData['reenviar_mail']) && (int) $rol !== ROLE_ADMIN) {
        $passwordActual = Usuario::obtenerPlainPassword($id);

        if ($passwordActual !== null) {
            $mailOk = enviarMailCredenciales(
                $nombre,
                $email,
                $passwordActual,
                roleToMailString($rol)
            );

            if (!$mailOk) {
                setFlash('error', 'Usuario actualizado, pero no se pudo enviar el mail.');
                return [
                    'success' => true,
                    'message' => 'Usuario actualizado, pero no se pudo enviar el mail.',
                ];
            }

            setFlash('success', 'Usuario actualizado y credenciales reenviadas.');
            return [
                'success' => true,
                'message' => 'Usuario actualizado y credenciales reenviadas.',
            ];
        }
    }

    setFlash('success', 'Usuario modificado correctamente.');
    return ['success' => true, 'message' => 'Usuario modificado correctamente.'];
}

/**
 * Elimina un usuario de la BD por ID.
 *
 * @param array $postData Datos del formulario (id).
 * @return array Resultado con 'success' bool y 'message' string.
 */
function eliminarUsuario($postData)
{
    $id = (int) ($postData['id'] ?? 0);

    if ($id <= 0) {
        return ['success' => false, 'message' => 'ID inválido.'];
    }

    $ok = Usuario::eliminar($id);

    if (!$ok) {
        return ['success' => false, 'message' => 'No se pudo eliminar el usuario.'];
    }

    setFlash('success', 'Usuario eliminado correctamente.');
    return ['success' => true, 'message' => 'Usuario eliminado correctamente.'];
}

/**
 * Resetea la contraseña de un usuario (cifrado reversible con sodium).
 *
 * @param array $postData Datos del formulario (id, password).
 * @return array Resultado con 'success' bool y 'message' string.
 */
function resetearPassword($postData)
{
    $id       = (int) ($postData['id'] ?? 0);
    $password = $postData['password'] ?? '';

    if ($id <= 0 || $password === '') {
        return ['success' => false, 'message' => 'Datos incompletos.'];
    }

    if (strlen($password) < 6) {
        return ['success' => false, 'message' => 'La contraseña debe tener al menos 6 caracteres.'];
    }

    $ok = Usuario::cambiarPassword($id, $password);

    if (!$ok) {
        return ['success' => false, 'message' => 'No se pudo resetear la contraseña.'];
    }

    return ['success' => true, 'message' => 'Contraseña reseteada correctamente.'];
}
