<?php

function getAttendeesCacheDir()
{
    return __DIR__ . '/../cache';
}

function getAttendeesCachePath($tipo = null)
{
    $name = $tipo === null ? 'meta.json' : $tipo . '.json';
    return getAttendeesCacheDir() . '/' . $name;
}

function attendeesUsesGzip($tipo)
{
    return $tipo === 'second_forms';
}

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

function saveAttendeesMeta(array $meta)
{
    $contents = json_encode($meta, JSON_UNESCAPED_UNICODE);

    if ($contents === false) {
        return false;
    }

    return writeWithLock(getAttendeesCachePath(), $contents);
}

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

function attendeesFingerprint(array $rawApiData)
{
    return md5(json_encode($rawApiData, JSON_UNESCAPED_UNICODE));
}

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
