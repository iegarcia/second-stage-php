<?php

define('ATTENDEES_CHECK_TTL', 300);

require_once __DIR__ . '/../services/CacheService.php';

function shouldCheckData()
{
    $lastCheck = $_SESSION['attendees_checked_at'] ?? 0;
    return (time() - $lastCheck) > ATTENDEES_CHECK_TTL;
}

function getData()
{
    if (! shouldCheckData() && isset($_SESSION['attendees_checked_at'])) {
        return;
    }

    $url      = "https://premiosostenibilidad.com.ar/wp-json/mo/v1";
    $response = @file_get_contents($url . "/enrolled");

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

function getSecondForms(array $data)
{
    $excludedForms = [FORM_INSCRIPCIONES, REPORTE_INTEGRADO, REPORTE_SOSTENIBILIDAD, REPORTE_INNOVACION];

    return array_filter($data, function ($item) use ($excludedForms) {
        return ! in_array($item['form_id'], $excludedForms);
    });
}

function filterByForm($id, array $data)
{
    return array_filter($data, function ($a) use ($id) {
        return $a['form_id'] === $id;
    });
}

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
