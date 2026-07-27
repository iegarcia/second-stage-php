<?php

/**
 * Retorna la ruta absoluta al directorio cache/.
 *
 * @return string Ruta del directorio de cache.
 */
function getAttendeesCacheDir()
{
    return __DIR__ . '/../cache';
}

/**
 * Retorna la ruta a un archivo de cache (o meta.json si tipo es null).
 *
 * @param string|null $tipo 'inscriptions', 'second_forms', etc., o null para meta.
 * @return string Ruta completa al archivo.
 */
function getAttendeesCachePath($tipo = null)
{
    $name = $tipo === null ? 'meta.json' : $tipo . '.json';
    return getAttendeesCacheDir() . '/' . $name;
}

/**
 * Indica si un tipo de cache usa compresión gzip.
 *
 * @param string $tipo Tipo de cache.
 * @return bool True si se comprime con gzip.
 */
function attendeesUsesGzip($tipo)
{
    return $tipo === 'second_forms';
}

/**
 * Resuelve la ruta real del archivo de cache, probando primero .json y luego .json.gz.
 *
 * @param string $tipo Tipo de cache.
 * @return array [ruta, bool: es_gzip].
 */
function resolveCacheFile($tipo)
{
    $base = getAttendeesCachePath($tipo);

    if (file_exists($base)) {
        return [$base, false];
    }

    if (attendeesUsesGzip($tipo)) {
        $gz = $base . '.gz';
        if (file_exists($gz)) {
            return [$gz, true];
        }
    }

    return [$base, false];
}

/**
 * Carga datos desde un archivo de cache (descomprime gzip si corresponde).
 *
 * @param string $tipo Tipo de cache ('inscriptions', 'second_forms', etc.).
 * @return array|null Array con 'data' y 'meta', o null si no existe o falla.
 */
function loadAttendeesCache($tipo)
{
    if (!in_array($tipo, ['inscriptions', 'second_forms', 'integrated_reports', 'sustainability_reports'], true)) {
        return null;
    }

    [$path, $gz] = resolveCacheFile($tipo);

    if (!file_exists($path)) {
        return null;
    }

    $raw = @file_get_contents($path);

    if ($raw === false || $raw === '') {
        return null;
    }

    if ($gz) {
        $raw = @gzdecode($raw);
        if ($raw === false || $raw === '') {
            return null;
        }
    }

    return json_decode($raw, true);
}

/**
 * Guarda datos en cache, con compresión gzip opcional para second_forms.
 * Limpia el archivo plano si existe al migrar a .gz y viceversa.
 * Usa writeWithLock() para escritura atómica con flock.
 *
 * @param string     $tipo Tipo de cache.
 * @param mixed      $data Datos a guardar.
 * @param array|null $meta Metadatos adicionales a incluir en el payload.
 * @return bool True si se guardó correctamente.
 */
function saveAttendeesCache($tipo, $data, $meta = null)
{
    if (!in_array($tipo, ['inscriptions', 'second_forms', 'integrated_reports', 'sustainability_reports'], true)) {
        return false;
    }

    $dir = getAttendeesCacheDir();
    if (!is_dir($dir) && !mkdir($dir, 0755, true) && !is_dir($dir)) {
        return false;
    }

    $payload = ['data' => $data, 'meta' => $meta];
    $contents = json_encode($payload, JSON_UNESCAPED_UNICODE);

    if ($contents === false) {
        return false;
    }

    $basePath = getAttendeesCachePath($tipo);

    if (attendeesUsesGzip($tipo)) {
        $path     = $basePath . '.gz';
        $contents = gzencode($contents, 9);
        if ($contents === false) {
            return false;
        }
    } else {
        $path = $basePath;
    }

    if (file_exists($basePath)) {
        @unlink($basePath);
    }

    return writeWithLock($path, $contents);
}

/**
 * Carga el archivo meta.json con fingerprint y timestamp de la última descarga.
 *
 * @return array|null Array con 'fingerprint', 'fetched_at', 'count' o null si no existe.
 */
function loadAttendeesMeta()
{
    $path = getAttendeesCachePath();

    if (!file_exists($path)) {
        return null;
    }

    $contents = @file_get_contents($path);

    if ($contents === false || $contents === '') {
        return null;
    }

    return json_decode($contents, true);
}

/**
 * Guarda el archivo meta.json con el fingerprint y timestamp actual.
 *
 * @param array $meta Datos del meta (fingerprint, fetched_at, count).
 * @return bool True si se guardó correctamente.
 */
function saveAttendeesMeta(array $meta)
{
    $contents = json_encode($meta, JSON_UNESCAPED_UNICODE);

    if ($contents === false) {
        return false;
    }

    return writeWithLock(getAttendeesCachePath(), $contents);
}

/**
 * Elimina archivos de cache. Si tipo es null, borra todos los archivos conocidos.
 * Si tipo está especificado, borra ese archivo (y su .gz si aplica).
 *
 * @param string|null $tipo Tipo de cache a eliminar, o null para todos.
 */
function deleteAttendeesCache($tipo = null)
{
    if ($tipo === null) {
        foreach (['meta.json', 'inscriptions.json', 'second_forms.json', 'second_forms.json.gz', 'integrated_reports.json', 'sustainability_reports.json'] as $name) {
            $p = getAttendeesCacheDir() . '/' . $name;
            if (file_exists($p)) {
                @unlink($p);
            }
        }
        return;
    }

    $base = getAttendeesCachePath($tipo);
    if (file_exists($base)) {
        @unlink($base);
    }
    if (attendeesUsesGzip($tipo)) {
        $gz = $base . '.gz';
        if (file_exists($gz)) {
            @unlink($gz);
        }
    }
}

/**
 * Genera un md5 del raw data de la API para detectar cambios (cache busting).
 *
 * @param array $rawApiData Datos crudos de la API.
 * @return string MD5 hash.
 */
function attendeesFingerprint(array $rawApiData)
{
    return md5(json_encode($rawApiData, JSON_UNESCAPED_UNICODE));
}

/**
 * Escribe contenido a un archivo con bloqueo exclusivo (flock LOCK_EX).
 * Trunca el archivo primero para evitar datos residuales.
 *
 * @param string $path     Ruta al archivo.
 * @param string $contents Contenido a escribir.
 * @return bool True si se escribió correctamente.
 */
function writeWithLock($path, $contents)
{
    $handle = @fopen($path, 'c+');

    if ($handle === false) {
        return false;
    }

    if (!flock($handle, LOCK_EX)) {
        fclose($handle);
        return false;
    }

    ftruncate($handle, 0);
    rewind($handle);
    $result = fwrite($handle, $contents);
    fflush($handle);
    flock($handle, LOCK_UN);
    fclose($handle);

    return $result !== false;
}
