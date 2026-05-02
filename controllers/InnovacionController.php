<?php
require_once __DIR__ . '/../services/db.php';
require_once __DIR__ . '/ApiController.php';
require_once __DIR__ . '/../models/Innovacion.php';

if (empty($_SESSION['attendees'])) {
    getData();
}

function getInnovacionData($id)
{
    $innovation = $_SESSION["sustainability_reports"] ?? [];

    $attendeeDetails = array_filter($inscriptions, function ($a) use ($id) {
        return ($a["id"]) == $id;
    });
    $attendeeDetails = reset($attendeeDetails);

    $reportData = null;
    $email      = $attendeeDetails["email"] ?? '';

    foreach ($innovation as $report) {
        if ($report["email"] === $email) {
            if (strpos($report["category"] ?? '', "Innovación") !== false) {
                $reportData = $report;
                break;
            }
        }
    }

    return [
        "persona_empresa_organizacion" => ($attendeeDetails["name"] ?? "") . " - " . ($attendeeDetails["company"] ?? ""),
        "nombre_anio_reporte"          => $reportData["report"] ?? "",
        "categoria"                    => $reportData["category"],
        "innovacion_lograda"           => $reportData["innovation"] ?? "",
        "email"                        => $email,
        "entry_id"                     => $id,
    ];
}

function getInnovacionModel()
{
    global $pdo;
    return new Innovacion($pdo);
}

function procesarInnovacion($formData)
{
    $modelo = getInnovacionModel();
    return $modelo->guardar($formData);
}
