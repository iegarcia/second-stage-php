<?php
require_once __DIR__ . '/../services/db.php';
require_once __DIR__ . '/ApiController.php';
require_once __DIR__ . '/../models/Integrado.php';

if (empty($_SESSION['attendees'])) {
    getData();
}

function getIntegradoData($id)
{
    $integrados = $_SESSION["integrated_reports"] ?? [];

// Buscar directamente en integrated_reports por ID
    $reportData = null;
    foreach ($integrados as $report) {
        if (isset($report["id"]) && $report["id"] == $id) {
            $reportData = $report;
            break;
        }
    }

    if (! $reportData) {
        return [
            "persona_empresa_organizacion" => "No encontrado",
            "nombre_anio_reporte"          => "",
            "categoria"                    => "",
            "email"                        => "",
            "entry_id"                     => $id,
        ];
    }

    return [
        "persona_empresa_organizacion" => ($reportData["name"] ?? "") . " - " . ($reportData["company"] ?? ""),
        "nombre_anio_reporte"          => $reportData["report"] ?? "",
        "categoria"                    => $reportData["category"] ?? "",
        "email"                        => $reportData["email"] ?? "",
        "entry_id"                     => $id,
    ];
}

function getIntegradoModel()
{
    global $pdo;
    return new Integrado($pdo);
}

function procesarIntegrado($formData)
{
    $modelo = getIntegradoModel();
    return $modelo->guardar($formData);
}
