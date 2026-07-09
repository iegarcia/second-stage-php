<?php

/**
 * Controller para el formulario de categorías
 * 
 * Maneja la obtención de detalles de las inscripciones, asi como el guardado de evaluaciones 
 * en la base de datos
 * 
 * @package SecondStagePHP/Controllers
 */

require_once __DIR__ . '/../services/db.php';
require_once __DIR__ . '/ApiController.php';
require_once __DIR__ . '/../models/Formulario.php';

// Inicializar sesión con datos de la API si no existen
// Esto evita tener que consultar la API en cada request
if (empty($_SESSION['attendees'])) {
    getData();
}

/**
 * Extrae los datos principales de un inscripto desde el JSON de fields de WordPress
 * 
 * ESTRATEGIA HÍBRIDA PARA MANEJAR INCONSISTENCIAS DE WORDPRESS:
 * 1. Intenta con índices fijos (1, 2, 4, 35) - rápido para 95% de los casos
 * 2. Si algún campo está vacío, busca por nombre del campo - robusto para los "rebeldes"
 * 
 * Los IDs de campo pueden variar entre formularios porque WordPress Forms
 * asigna IDs secuenciales que cambian si se agregan/eliminan campos.
 * 
 * @param string $details JSON con los fields del formulario (campo "fields" de la API)
 * @return array Array asociativo con keys: people, initiative, category
 */
function getDetails($details)
{
    $data = array();
    $test = json_decode($details, true);

    // Si el JSON no es válido o está vacío, retornar valores por defecto
    if (!is_array($test)) {
        return array(
            "people" => "Desconocido",
            "initiative" => "Sin nombre",
            "category" => "Sin categoría"
        );
    }

    // INTENTO 1: Índices fijos (rápido, funciona para 95% de los casos)
    // Los IDs de campo pueden variar entre formularios, pero usualmente son consistentes
    // para un mismo tipo de formulario (ej: todos los del Grupo Uno tienen misma estructura)
    $persona = isset($test["1"]["value"]) ? $test["1"]["value"] : null;
    $empresa = isset($test["2"]["value"]) ? $test["2"]["value"] : null;
    $iniciativa = isset($test["4"]["value"]) ? $test["4"]["value"] : null;
    $categoria = isset($test["35"]["value"]) ? $test["35"]["value"] : null;

    // INTENTO 2: Si algún campo está vacío, buscar por nombre (solo para los "rebeldes")
    // Esto tiene un costo de rendimiento mínimo (<1ms, ~30-40 iteraciones máx)
    // pero salva los casos edge donde los IDs de campo no coinciden
    if (empty($persona) || empty($empresa) || empty($iniciativa) || empty($categoria)) {
        foreach ($test as $field) {
            if (empty($field['name']) || empty($field['value'])) continue;

            $fieldName = $field['name'];
            $fieldValue = $field['value'];

            // Solo completar los que están vacíos
            // Usar comparación exacta para campos críticos, parcial para otros
            if (empty($persona) && $fieldName === 'Nombre') {
                $persona = $fieldValue;
            } elseif (empty($empresa) && ($fieldName === 'Empresa / Organización' || $fieldName === 'Empresa/Organización')) {
                $empresa = $fieldValue;
            } elseif (empty($iniciativa) && (stripos($fieldName, 'iniciativa') !== false || stripos($fieldName, 'proyecto') !== false || stripos($fieldName, 'programa') !== false)) {
                $iniciativa = $fieldValue;
            } elseif (empty($categoria) && stripos($fieldName, 'categor') !== false) {
                $categoria = $fieldValue;
            }
        }
    }

    // Valores por defecto si todo falló (casos extremos)
    $persona = $persona ?: "Desconocido";
    $empresa = $empresa ?: "";
    $iniciativa = $iniciativa ?: "Sin nombre";
    $categoria = $categoria ?: "Sin categoría";

    array_push($data, array(
        "people" => trim($persona . ' ' . $empresa),
        "initiative" => $iniciativa,
        "category" => $categoria
    ));

    return reset($data);
}

/**
 * Retorna una instancia del modelo Formulario
 * 
 * @return Formulario Instancia del modelo para operaciones de BD
 */
function getFormularioModel()
{
    global $pdo;
    return new Formulario($pdo);
}

/**
 * Obtiene datos guardados previamente para un evaluador y empresa
 * 
 * Busca en la tabla wp_second_stage_formulario usando como clave única:
 * - persona_empresa_organizacion
 * - iniciativa
 * - juez
 * 
 * @param string $persona Nombre de la persona/empresa (concatenado)
 * @param string $iniciativa Nombre de la iniciativa
 * @param string $juez Nombre del juez evaluador (desde $_SESSION['user']['name'])
 * @return array|false Array con los datos guardados o false si no existen
 */
function getDatosGuardados($persona, $iniciativa, $juez)
{
    $modelo = getFormularioModel();
    return $modelo->obtenerPorClave($persona, $iniciativa, $juez);
}

/**
 * Procesa el envío del formulario y guarda los datos en la BD
 * 
 * Determina si es guardado parcial (borrador) o final (cerrado)
 * y retorna el estado para que la vista maneje el mensaje y redirección.
 * 
 * @param array $formData Datos del formulario POST con keys:
 *   - parcial: '1' para borrador, '0' para final
 *   - cerrado: se calcula automáticamente (0 si parcial=1, 1 si parcial=0)
 *   - juez, persona_empresa_organizacion, iniciativa, categoría, etc.
 * @return array Array con keys:
 *   - success: bool, true si se guardó correctamente
 *   - tipo: string, mensaje a mostrar ('Datos guardados para mas tarde' | 'Evaluación cerrada')
 */
function procesarFormulario($formData)
{
    $modelo = getFormularioModel();
    $resultado = $modelo->guardar($formData);

    // Determinar tipo de guardado para mostrar mensaje adecuado
    // parcial=1 → borrador (puede seguir editando)
    // parcial=0 → final (cerrado, no se puede modificar)
    $esBorrador = isset($formData['parcial']) && $formData['parcial'] == '1';
    $tipo = $esBorrador ? 'Datos guardados para mas tarde' : 'Evaluación cerrada';

    // Retornar estado para que la vista maneje el mensaje y redirección
    return array(
        'success' => $resultado,
        'tipo' => $tipo
    );
}
