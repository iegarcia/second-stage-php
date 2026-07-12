<?php
require_once __DIR__ . '/../services/db.php';
require_once __DIR__ . '/ApiController.php';
require_once __DIR__ . '/../models/Integrado.php';
require_once __DIR__ . '/../helpers/functions.php';


if (empty($_SESSION['attendees'])) {
    getData();
}

function getIntegradoData($id)
{
    $integrados = $_SESSION["integrated_reports"] ?? [];

    // 1. Buscar postulante por entry_id en sesión
    $reportData = null;
    foreach ($integrados as $report) {
        if (isset($report["id"]) && $report["id"] == $id) {
            $reportData = $report;
            break;
        }
    }

    if (!$reportData) {
        return [
            "persona_empresa_organizacion" => "No encontrado",
            "nombre_anio_reporte"          => "",
            "categoria"                    => "",
            "email"                        => "",
            "entry_id"                     => $id,
        ];
    }

    // 2. Construir nombre de empresa/organización
    $persona_empresa_organizacion = ($reportData["name"] ?? "") . " - " . ($reportData["company"] ?? "");
    $juez                         = $_SESSION['user']['name'] ?? '';

    // 3. Buscar evaluación guardada por nombre + reporte + juez
    $modelo = getIntegradoModel();
    $saved  = $modelo->obtenerPorClave($persona_empresa_organizacion, $reportData["report"] ?? '', $juez);

    // 4. Retornar datos del postulante + datos guardados (si existen)
    return [
        "persona_empresa_organizacion" => $persona_empresa_organizacion,
        "nombre_anio_reporte"          => $reportData["report"] ?? "",
        "categoria"                    => $reportData["category"] ?? "",
        "email"                        => $reportData["email"] ?? null,
        "entry_id"                     => $id,
        // Sobrescribir con datos guardados si existen
        ...($saved ?: [])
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
    return procesarEvaluacion($modelo, $formData);
}
