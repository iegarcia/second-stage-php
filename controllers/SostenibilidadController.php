<?php
require_once __DIR__ . '/../services/db.php';
require_once __DIR__ . '/../components/AuthHelper.php';
require_once __DIR__ . '/ApiController.php';
require_once __DIR__ . '/../models/Sostenibilidad.php';
require_once __DIR__ . '/../helpers/functions.php';

if (shouldCheckData()) {
    getData();
}

/**
 * Obtiene los datos de un postulante de sostenibilidad desde sesión y la evaluación guardada en DB.
 *
 * Busca en $_SESSION["sustainability_reports"] por entry_id, arma el nombre
 * "persona - empresa" y consulta la evaluación existente en la tabla sostenibilidad.
 *
 * @param int|string $id Entry ID del postulante (WordPress).
 * @return array|null Datos del postulante + evaluación guardada, o null si no existe.
 */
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
    // Auditores buscan sin filtrar por juez (ven la evaluación de cualquier juez)
    $juez                         = isAuditor() ? '' : ($_SESSION['user']['name'] ?? '');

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

/**
 * Factoría que retorna una instancia del modelo Sostenibilidad con el PDO global.
 *
 * @return Sostenibilidad
 */
function getSostenibilidadModel()
{
    global $pdo;
    return new Sostenibilidad($pdo);
}

/**
 * Procesa el POST del formulario de evaluación de Sostenibilidad.
 *
 * Delega en procesarEvaluacion() (helpers/functions.php) con el modelo correspondiente.
 *
 * @param array $formData Datos del formulario ($_POST).
 * @return array Resultado con 'success' bool y 'message' string.
 */
function procesarSostenibilidad($formData)
{
    $modelo = getSostenibilidadModel();
    return procesarEvaluacion($modelo, $formData);
}
