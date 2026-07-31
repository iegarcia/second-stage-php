<?php

require_once __DIR__ . "/ApiController.php";
require_once __DIR__ . "/DetalleController.php";
require_once __DIR__ . "/../models/Usuario.php";
require_once __DIR__ . "/../config/constants.php";

if (shouldCheckData()) {
    getData();
}

/**
 * Verifica si un inscripto está apto para evaluación
 * (tiene formulario de segunda instancia disponible)
 *
 * @param array $inscripcion Datos del inscripto (con email y category)
 * @return bool true si está apto, false si espera segunda instancia
 */
function esAptoEvaluacion($inscripcion)
{
    // Si es reporte, buscar en integrated_reports o sustainability_reports
    if (isReport($inscripcion)) {
        $secondForm = searchReportsData($inscripcion);
        return $secondForm !== false && $secondForm !== null;
    } else {
        // Si es primera instancia, buscar en second_forms
        $secondForm = searchSecondForm($inscripcion);
        return $secondForm !== false && $secondForm !== null;
    }
}

/**
 * Obtiene el estado de evaluación de un inscripto
 * Busca en la BD si existe evaluación guardada para este inscripto + juez
 *
 * @param array $inscripcion Datos del inscripto
 * @return string 'Habilitado', 'En proceso', o 'Cerrada'
 */
/**
 * Obtiene el estado de evaluación de un inscripto.
 *
 * Juez: filtra por `juez` (su propio nombre).
 * Auditor: ve el estado agregado sin importar quién es el juez
 *          (existe evaluación cerrada o en proceso = en proceso / cerrada).
 *
 * @param array $inscripcion Datos del inscripto (con email y category)
 * @return string 'Habilitado', 'En proceso', o 'Cerrada'.
 */
function obtenerEstadoEvaluacion($inscripcion)
{
    global $pdo;

    $persona    = trim($inscripcion['name'] . ' ' . ($inscripcion['company'] ?? ''));
    $iniciativa = $inscripcion['initiative'];
    $userRole   = $_SESSION['user']['role'] ?? ROLE_JUEZ;

    // Determinar qué tabla buscar según la categoría
    $categoria = $inscripcion['category'] ?? '';
    $tabla     = null;

    if (strpos($categoria, 'Reporte Integrado') !== false) {
        $tabla        = db_table_prefix() . 'second_stage_integrado';
        $campo_nombre = 'nombre_anio_reporte';
    } elseif (strpos($categoria, 'Sostenibilidad') !== false) {
        $tabla        = db_table_prefix() . 'second_stage_sostenibilidad';
        $campo_nombre = 'nombre_anio_reporte';
    } elseif (strpos($categoria, 'Innovación') !== false || strpos($categoria, 'Innovacion') !== false) {
        $tabla        = db_table_prefix() . 'second_stage_innovacion';
        $campo_nombre = 'nombre_anio_reporte';
    } else {
        // Primera instancia
        $tabla        = db_table_prefix() . 'second_stage_formulario';
        $campo_nombre = 'iniciativa';
    }

    if (! $tabla) {
        return ESTADO_NUEVO;
    }

    // Construir query: juez filtra por su nombre; auditor/admin no
    try {
        if ($userRole === ROLE_JUEZ) {
            $juez = $_SESSION['user']['name'] ?? '';
            $sql = "SELECT parcial, cerrado FROM $tabla
                    WHERE persona_empresa_organizacion = :persona
                    AND $campo_nombre = :iniciativa
                    AND juez = :juez
                    LIMIT 1";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':persona'    => $persona,
                ':iniciativa' => $iniciativa,
                ':juez'       => $juez,
            ]);
        } else {
            // Admin y auditor: ven el estado sin filtrar por juez.
            // Si hay AL MENOS una evaluación en proceso o cerrada, devuelve ese estado.
            $sql = "SELECT parcial, cerrado FROM $tabla
                    WHERE persona_empresa_organizacion = :persona
                    AND $campo_nombre = :iniciativa
                    LIMIT 1";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':persona'    => $persona,
                ':iniciativa' => $iniciativa,
            ]);
        }

        $evaluacion = $stmt->fetch(PDO::FETCH_ASSOC);

        if (! $evaluacion) {
            return ESTADO_NUEVO;
        }

        if ($evaluacion['cerrado'] == 1) {
            return ESTADO_EVALUADO;
        }

        if ($evaluacion['parcial'] == 1) {
            return ESTADO_EN_PROCESO;
        }

        return ESTADO_NUEVO;
    } catch (PDOException $e) {
        // Tabla no existe (ej: borrada con drop)
        return ESTADO_NUEVO;
    }
}

/**
 * Filtra las inscripciones según el rol y las categorías del usuario logueado.
 *
 * - ADMIN: ve todo.
 * - AUDITOR: ve evaluaciones en proceso y cerradas (no habilitadas).
 * - JUEZ: ve solo las categorías asignadas en $_SESSION['user']['categories'].
 *
 * @return array Lista de inscripciones filtrada.
 */
function getDataByCategory()
{
    $data = $_SESSION['inscriptions'];
    $userCategories = $_SESSION["user"]["categories"] ?? [];
    $userRole = $_SESSION["user"]["role"] ?? ROLE_JUEZ;

    // Si es administrador, muestra todo
    if ($userRole === ROLE_ADMIN) {
        return $data;
    }

    // Si es auditor, muestra evaluaciones en proceso y cerradas
    if ($userRole === ROLE_AUDITOR) {
        return array_filter($data, function ($inscripcion) {
            $estado = obtenerEstadoEvaluacion($inscripcion);
            return $estado === ESTADO_EVALUADO || $estado === ESTADO_EN_PROCESO;
        });
    }

    // Si es juez sin categorías asignadas, no muestra nada
    if (empty($userCategories)) {
        return [];
    }

    // Filtrar por categorías del juez
    $filteredData = array_filter($data, function ($a) use ($userCategories) {
        return in_array($a['category'], $userCategories);
    });

    return $filteredData;
}
