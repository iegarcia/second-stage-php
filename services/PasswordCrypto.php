<?php

/**
 * PasswordCrypto - Encriptación reversible con libsodium
 *
 * Replica el comportamiento de crypto-js del proyecto React original
 * (src/services/auth.js → AES.encrypt / recoverPass) pero usando
 * sodium_crypto_secretbox de libsodium, nativo en PHP 7.2+.
 *
 * Guarda en BD tres componentes por usuario:
 *   - password_encrypted (ciphertext autenticado)
 *   - nonce              (random, único por encriptación)
 *   - key                (32 bytes, generado por keygen)
 *
 * La "key" por usuario vive en la BD (campo `code` por usuario).
 */

if (!function_exists('sodium_crypto_secretbox')) {
    trigger_error('La extensión sodium no está disponible. No se puede usar PasswordCrypto.', E_USER_ERROR);
}

/**
 * Encripta una contraseña en plain text.
 *
 * @param string $plaintext
 * @return array{cipher: string, nonce: string, key: string} (todas base64)
 */
function passwordEncrypt($plaintext)
{
    $key   = sodium_crypto_secretbox_keygen();                                      // 32 bytes
    $nonce = random_bytes(SODIUM_CRYPTO_SECRETBOX_NONCEBYTES);                      // 24 bytes
    $cipher = sodium_crypto_secretbox($plaintext, $nonce, $key);

    return [
        'cipher' => base64_encode($cipher),
        'nonce'  => base64_encode($nonce),
        'key'    => base64_encode($key),
    ];
}

/**
 * Desencripta y devuelve la contraseña en plain text.
 *
 * @param string $cipherB64 ciphertext base64
 * @param string $nonceB64  nonce base64
 * @param string $keyB64    key base64
 * @return string|false Plain text, o false si falla la autenticación
 */
function passwordDecrypt($cipherB64, $nonceB64, $keyB64)
{
    $cipher = base64_decode($cipherB64);
    $nonce  = base64_decode($nonceB64);
    $key    = base64_decode($keyB64);

    if ($cipher === false || $nonce === false || $key === false) {
        return false;
    }

    $plaintext = sodium_crypto_secretbox_open($cipher, $nonce, $key);

    return ($plaintext === false) ? false : $plaintext;
}
