<?php
require_once __DIR__ . '/../services/db.php';
require_once __DIR__ . '/ApiController.php';
require_once __DIR__ . '/../models/Sostenibilidad.php';
require_once __DIR__ . '/../helpers/functions.php';

if (shouldCheckData()) {
    getData();
}

function getSostenibilidadData($id)
{
    $sostenibilidad = $_SESSION["sustainability_reports"] ?? [];

    // 1. Buscar postulante por entry_id (WordPress) en sesión
    $attendeeDetails = array_filter($sostenibilidad, function ($a) use ($id) {
        return ($a["id"]) == $id;
    });
    $attendeeDetails = reset($attendeeDetails);

    if (! $attendeeDetails) {
        return null;
    }

    // 2. Construir nombre de empresa/organización
    $persona_empresa_organizacion = ($attendeeDetails["name"] ?? "") . " - " . ($attendeeDetails["company"] ?? "");
    $juez                         = $_SESSION['user']['name'] ?? '';

    // 3. Buscar evaluación guardada por nombre + reporte + juez
    $modelo = getSostenibilidadModel();
    $saved  = $modelo->obtenerPorNombreYJuez($persona_empresa_organizacion, $attendeeDetails["report"] ?? '', $juez);

    // 4. Retornar datos del postulante + datos guardados (si existen)
    return [
        "persona_empresa_organizacion" => $persona_empresa_organizacion,
        "nombre_anio_reporte"          => $attendeeDetails["report"] ?? "",
        "categoria"                    => $attendeeDetails["category"] ?? "",
        "email"                        => $attendeeDetails["email"] ?? null,
        "entry_id"                     => $id,
        // Sobrescribir con datos guardados si existen
        ...($saved ?: [])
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
    return procesarEvaluacion($modelo, $formData);
}
