<?php
require_once __DIR__ . '/../services/db.php';
require_once __DIR__ . '/ApiController.php';
require_once __DIR__ . '/../models/Sostenibilidad.php';

if (empty($_SESSION['attendees'])) {
    getData();
}

function getSostenibilidadData($id)
{
    $sostenibilidad = $_SESSION["sustainability_reports"] ?? [];

    $attendeeDetails = array_filter($sostenibilidad, function ($a) use ($id) {
        return ($a["id"]) == $id;
    });
    $attendeeDetails = reset($attendeeDetails);
    $reportData      = null;
    $email           = $attendeeDetails["email"] ?? '';

    foreach ($sostenibilidad as $report) {
        if ($report["email"] === $email) {
            $reportData = $report;
            break;
        }
    }

    return [
        "persona_empresa_organizacion" => ($attendeeDetails["name"] ?? "") . " - " . ($attendeeDetails["company"] ?? ""),
        "nombre_anio_reporte"          => $reportData["report"] ?? "",
        "categoria"                    => $attendeeDetails["category"] ?? "",
        "email"                        => $email,
        "entry_id"                     => $id,
    ];
}

function getSostenibilidadModel()
{
    global $pdo;
    return new Sostenibilidad($pdo);
}

function procesarSostenibilidad($formData)
{
    $modelo = getSostenibilidadModel();
    return $modelo->guardar($formData);
}
