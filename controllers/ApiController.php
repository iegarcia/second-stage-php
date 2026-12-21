<?php

define('ATTENDEES_CHECK_TTL', 300);

require_once __DIR__ . '/../services/CacheService.php';

function shouldCheckData()
{
    $lastCheck = $_SESSION['attendees_checked_at'] ?? 0;
    return (time() - $lastCheck) > ATTENDEES_CHECK_TTL;
}

/**
 * Obtiene los datos de la API de WordPress y los procesa en sesión.
 *
 * Si el cache por fingerprint coincide, restaura desde archivos sin llamar a la API.
 * Si pasó el TTL (5 min) o el fingerprint cambió, descarga y procesa todo de nuevo.
 * Puebla $_SESSION con: inscriptions, second_forms, integrated_reports, sustainability_reports.
 */
function getData()
{
    if (! shouldCheckData() && isset($_SESSION['attendees_checked_at'])) {
        return;
    }

    $apiBase = rtrim(app_config('WP_API_BASE', 'https://premiosostenibilidad.com.ar/wp-json/mo/v1'), '/');
    $response = @file_get_contents($apiBase . '/enrolled');

    if ($response === false) {
        return;
    }

    $raw = json_decode($response, true);

    if (! is_array($raw)) {
        return;
    }

    $now         = time();
    $fingerprint = attendeesFingerprint($raw);
    $meta        = loadAttendeesMeta();

    if ($meta !== null && ($meta['fingerprint'] ?? null) === $fingerprint) {
        restoreFromCache();
        $_SESSION['attendees_checked_at'] = $now;
        return;
    }

    $inscriptions          = getInscriptions($raw);
    $secondForms           = getSecondForms($raw);
    $integratedReports     = getReportsData(REPORTE_INTEGRADO, $raw);
    $sustainabilityReports = getReportsData(REPORTE_SOSTENIBILIDAD, $raw);

    $_SESSION["inscriptions"]           = $inscriptions;
    $_SESSION["second_forms"]           = $secondForms;
    $_SESSION["integrated_reports"]     = $integratedReports;
    $_SESSION["sustainability_reports"] = $sustainabilityReports;
    $_SESSION["attendees_checked_at"]   = $now;

    saveAttendeesCache('inscriptions', $inscriptions, ['fingerprint' => $fingerprint, 'fetched_at' => $now, 'count' => count($inscriptions)]);
    saveAttendeesCache('second_forms', $secondForms, ['fingerprint' => $fingerprint, 'fetched_at' => $now, 'count' => count($secondForms)]);
    saveAttendeesCache('integrated_reports', $integratedReports, ['fingerprint' => $fingerprint, 'fetched_at' => $now, 'count' => count($integratedReports)]);
    saveAttendeesCache('sustainability_reports', $sustainabilityReports, ['fingerprint' => $fingerprint, 'fetched_at' => $now, 'count' => count($sustainabilityReports)]);
    saveAttendeesMeta([
        'fingerprint' => $fingerprint,
        'fetched_at'  => $now,
        'count'       => count($raw),
    ]);
}

/**
 * Restaura las 4 claves de sesión desde los archivos de cache.
 *
 * Cada tipo se carga con loadAttendeesCache(); si falta se deja array vacío.
 */
function restoreFromCache()
{
    $types = ['inscriptions', 'second_forms', 'integrated_reports', 'sustainability_reports'];

    foreach ($types as $type) {
        $cached = loadAttendeesCache($type);

        if ($cached !== null && array_key_exists('data', $cached)) {
            $_SESSION[$type] = $cached['data'];
        } else {
            $_SESSION[$type] = [];
        }
    }
}

/**
 * Filtra los elementos cuyo form_id no está en la lista de formularios conocidos.
 *
 * Los formularios excluidos son: inscripciones, integrado, sostenibilidad e innovación.
 * Lo que queda son "second forms" (otros formularios del sitio que no usamos).
 *
 * @param array $data Raw data de la API.
 * @return array Elementos con form_id fuera de la lista de excluidos.
 */
function getSecondForms(array $data)
{
    $excludedForms = [FORM_INSCRIPCIONES, REPORTE_INTEGRADO, REPORTE_SOSTENIBILIDAD, REPORTE_INNOVACION];

    return array_filter($data, function ($item) use ($excludedForms) {
        return ! in_array($item['form_id'], $excludedForms);
    });
}

/**
 * Filtra el raw data de la API por un form_id específico.
 *
 * @param int|string $id   Form ID a filtrar.
 * @param array      $data Raw data de la API.
 * @return array Elementos cuyo form_id coincide.
 */
function filterByForm($id, array $data)
{
    return array_filter($data, function ($a) use ($id) {
        return $a['form_id'] === $id;
    });
}

/**
 * Procesa las inscripciones desde el raw data de la API.
 *
 * Filtra por FORM_INSCRIPCIONES, decodifica el JSON de fields y
 * devuelve un array limpio con id, form_id, name, email, company, initiative, category.
 * Ordena alfabéticamente por name.
 *
 * @param array $data Raw data de la API.
 * @return array Lista limpiada y ordenada de inscripciones.
 */
function getInscriptions(array $data)
{
    $inscriptions        = filterByForm(FORM_INSCRIPCIONES, $data);
    $cleanedInscriptions = [];

    foreach ($inscriptions as $value) {
        $inscriptionsValues = json_decode($value['fields'], true);
        array_push($cleanedInscriptions, [
            "id"         => $value['entry_id'],
            "form_id"    => $value['form_id'],
            "name"       => $inscriptionsValues["16"]["value"] ?? '',
            "email"      => $inscriptionsValues["1"]["value"] ?? '',
            "company"    => $inscriptionsValues["3"]["value"] ?? '',
            "initiative" => $inscriptionsValues["2"]["value"] ?? '',
            "category"   => $inscriptionsValues["4"]["value"] ?? '',
        ]);
    }
    usort($cleanedInscriptions, function ($a, $b) {
        return strcmp($a['name'], $b['name']);
    });

    return $cleanedInscriptions;
}

/**
 * Procesa los reportes (sostenibilidad/integrado) desde el raw data de la API.
 *
 * Filtra por formId, decodifica el JSON de fields y devuelve un array limpio
 * con id, name, email, company, report, category, report_url, report_ddjj.
 *
 * @param int|string $formId Form ID del reporte (REPORTE_SOSTENIBILIDAD o REPORTE_INTEGRADO).
 * @param array      $data   Raw data de la API.
 * @return array Lista limpiada de reportes.
 */
function getReportsData($formId, array $data)
{
    $reports        = filterByForm($formId, $data);
    $cleanedReports = [];

    foreach ($reports as $value) {
        $reportsValues = json_decode($value['fields'], true);
        array_push($cleanedReports, [
            "id"          => $value['entry_id'],
            "name"        => $reportsValues["1"]["value"] ?? '',
            "email"       => $reportsValues["14"]["value"] ?? '',
            "company"     => $reportsValues["2"]["value"] ?? '',
            "report"      => $reportsValues["4"]["value"] ?? '',
            "category"    => $reportsValues["10"]["value"] ?? '',
            "report_url"  => $reportsValues["13"]["value"] ?? '',
            "report_ddjj" => $reportsValues["15"]["value"] ?? '',
        ]);
    }

    return $cleanedReports;
}
