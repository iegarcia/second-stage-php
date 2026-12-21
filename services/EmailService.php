<?php
/**
 * EmailService - Cliente HTTP simple basado en cURL
 *
 * Replica el comportamiento del axios del proyecto React original
 * (src/services/email.js): POST a la API REST de WordPress para
 * notificar al juez/auditor sus credenciales de acceso.
 */

if (!defined('EMAIL_API_BASE')) {
    define('EMAIL_API_BASE', rtrim(app_config('EMAIL_API_BASE', 'https://premiosostenibilidad.com.ar/wp-json/sendemailapi/v1'), '/'));
}

/**
 * Envía un mail con las credenciales al usuario recién dado de alta.
 *
 * Replica el body que mandaba el cliente React:
 *   { name, email, password, role }
 *
 * @param string $name     Nombre del usuario
 * @param string $email    Email del usuario (destinatario)
 * @param string $password Contraseña asignada (en plain text)
 * @param string $role     "juez" o "auditor" (string, no número)
 * @return bool true si la API respondió 2xx, false si falló
 */
function enviarMailCredenciales($name, $email, $password, $role)
{
    $url = EMAIL_API_BASE . '/enviar';

    $payload = json_encode([
        'name'     => $name,
        'email'    => $email,
        'password' => $password,
        'role'     => $role,
    ]);

    $ch = curl_init($url);

    // SSL: en hosting de prod (PHP 8.2.31) el bundle CA del sistema está OK.
    // En WAMP el cURL no trae cacert.pem, por eso deshabilitamos la verificación
    // SSL solo acá. En prod podría volver a habilitarse.
    $sslVerify = false;
    $caInfoPath = null;

    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => $payload,
        CURLOPT_HTTPHEADER     => [
            'Content-Type: application/json',
            'Content-Length: ' . strlen($payload),
            'Accept: application/json',
            'User-Agent: Mozilla/5.0 (compatible; SecondStagePHP/1.0)',
        ],
        CURLOPT_TIMEOUT        => 30,
        CURLOPT_SSL_VERIFYPEER => $sslVerify,
        CURLOPT_SSL_VERIFYHOST => $sslVerify ? 2 : 0,
    ]);

    if ($caInfoPath !== null) {
        curl_setopt($ch, CURLOPT_CAINFO, $caInfoPath);
    }

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error    = curl_error($ch);
    $errno    = curl_errno($ch);

    curl_close($ch);

    if ($response === false || $httpCode < 200 || $httpCode >= 300) {
        error_log("[EmailService] Fallo envio a {$email}: errno={$errno} | HTTP {$httpCode} | curl_err={$error} | response={$response}");
        return false;
    }

    return true;
}

/**
 * Mapea el rol numérico a la cadena esperada por la API de WP.
 *
 * @param int $rol ROLE_JUEZ (1) o ROLE_AUDITOR (2)
 * @return string
 */
function roleToMailString($rol)
{
    if ((int) $rol === ROLE_AUDITOR) {
        return 'auditor';
    }
    // Por defecto: juez (también si fuera admin)
    return 'juez';
}
