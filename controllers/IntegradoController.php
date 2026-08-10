<?php
require_once __DIR__ . '/../services/db.php';
require_once __DIR__ . '/../components/AuthHelper.php';
require_once __DIR__ . '/ApiController.php';
require_once __DIR__ . '/../models/Integrado.php';
require_once __DIR__ . '/../helpers/functions.php';


if (shouldCheckData()) {
    getData();
}

/**
 * Obtiene los datos de un postulante de Reporte Integrado desde sesión y la evaluación guardada en DB.
 *
 * Busca en $_SESSION["integrated_reports"] por entry_id, arma el nombre
 * "persona - empresa" y consulta la evaluación existente en la tabla integrado.
 *
 * @param int|string $id Entry ID del postulante (WordPress).
 * @return array Datos del postulante + evaluación guardada (o placeholders si no existe).
 */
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
    // Auditores buscan sin filtrar por juez (ven la evaluación de cualquier juez)
    $juez                         = isAuditor() ? '' : ($_SESSION['user']['name'] ?? '');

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

/**
 * Factoría que retorna una instancia del modelo Integrado con el PDO global.
 *
 * @return Integrado
 */
function getIntegradoModel()
{
    global $pdo;
    return new Integrado($pdo);
}

/**
 * Procesa el POST del formulario de evaluación de Reporte Integrado.
 *
 * Delega en procesarEvaluacion() (helpers/functions.php) con el modelo correspondiente.
 *
 * @param array $formData Datos del formulario ($_POST).
 * @return array Resultado con 'success' bool y 'message' string.
 */
function procesarIntegrado($formData)
{
    $modelo = getIntegradoModel();
    return procesarEvaluacion($modelo, $formData);
}
