<?php

function getData()
{
    $url      = "https://premiosostenibilidad.com.ar/wp-json/mo/v1";
    $response = @file_get_contents($url . "/enrolled");

    if ($response === false) {
        return;
    }

    $data = json_decode($response);

    if ($data === null) {
        return;
    }

    $newCount = count($data);
    $cachedCount = isset($_SESSION["attendees_count"]) ? $_SESSION["attendees_count"] : null;

    // Si el count no cambió y hay datos cacheados, no actualizar
    if ($cachedCount !== null && $cachedCount === $newCount && isset($_SESSION["attendees"])) {
        return;
    }

    // Actualizar con nuevos datos
    $_SESSION["attendees"]              = $data;
    $_SESSION["attendees_count"]        = $newCount;
    $_SESSION["inscriptions"]           = getInscriptions();
    $_SESSION["second_forms"]           = getSecondForms();
    $_SESSION["integrated_reports"]     = getReportsData(REPORTE_INTEGRADO);
    $_SESSION["sustainability_reports"] = getReportsData(REPORTE_SOSTENIBILIDAD);
}

function getSecondForms()
{
    $excludedForms = [FORM_INSCRIPCIONES, REPORTE_INTEGRADO, REPORTE_SOSTENIBILIDAD, REPORTE_INNOVACION];
    $data          = $_SESSION["attendees"];

    $filtered = array_filter($data, function ($item) use ($excludedForms) {
        return ! in_array($item->form_id, $excludedForms);
    });

    // return formatData($filtered);
    return $filtered;
}

function filterByForm($id)
{
    $data         = $_SESSION["attendees"];
    $filteredData = array_filter($data, function ($a) use ($id) {
        return $a->form_id === $id;
    });

    return $filteredData;
}

function getInscriptions()
{
    $inscriptions        = filterByForm(FORM_INSCRIPCIONES);
    $cleanedInscriptions = [];

    foreach ($inscriptions as $key => $value) {
        $inscriptionsValues = json_decode($value->fields, true);
        array_push($cleanedInscriptions, [
            "id"         => $inscriptions[$key]->entry_id,
            "form_id"    => $inscriptions[$key]->form_id,
            "name"       => $inscriptionsValues["16"]["value"],
            "email"      => $inscriptionsValues["1"]["value"],
            "company"    => $inscriptionsValues["3"]["value"],
            "initiative" => $inscriptionsValues["2"]["value"],
            "category"   => $inscriptionsValues["4"]["value"],
        ]);
    }
    usort($cleanedInscriptions, function ($a, $b) {
        return strcmp($a['name'], $b['name']);
    });

    return $cleanedInscriptions;
}

function getReportsData($formId)
{
    $reports = filterByForm($formId);
    $cleanedReports = [];

    foreach ($reports as $key => $value) {
        $reportsValues = json_decode($value->fields, true);
        array_push($cleanedReports, [
            "id"       => $reports[$key]->entry_id,
            "name"     => $reportsValues["1"]["value"],
            "email"    => $reportsValues["14"]["value"],
            "company"  => $reportsValues["2"]["value"],
            "report"   => $reportsValues["4"]["value"],
            "category" => $reportsValues["10"]["value"],
            "report_url" => $reportsValues["13"]["value"],
            "report_ddjj" => $reportsValues["15"]["value"],
        ]);
    }

    return $cleanedReports;
}

function getDataById($id)
{

    $data = $_SESSION["attendees"];

    $attendeeData = array_filter($data, function ($d) use ($id) {
        return $d->entry_id === $id;
    });

    return json_decode($attendeeData[0]->fields);
}
