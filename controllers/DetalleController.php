<?php

require_once __DIR__ . '/ApiController.php';

// Garantizar que los datos de sesión estén disponibles
if (shouldCheckData()) {
    getData();
}

/**
 * Busca un "second form" asociado a un inscripto dentro de la sesión.
 *
 * Recorre $_SESSION["second_forms"] y compara si el JSON serializado del campo
 * 'fields' contiene tanto el email como la categoría del inscripto.
 *
 * @param array $attendeeDetails Datos del inscripto (email, category, etc.).
 * @return array|null El primer second form que coincide, o null si no hay.
 */
function searchSecondForm($attendeeDetails)
{
    $proposals = $_SESSION["second_forms"] ?? [];
    // Si no hay formularios de segunda instancia, retornar null
    if (empty($proposals)) {
        return null;
    }

    if (! is_array($attendeeDetails) || empty($attendeeDetails['email']) || empty($attendeeDetails['category'])) {
        return null;
    }

    $email    = $attendeeDetails["email"];
    $category = $attendeeDetails["category"];

    $filter = array_filter($proposals, function ($obj) use ($email, $category) {

        $fieldsObj    = json_decode($obj['fields'], true);
        $fieldsString = json_encode($fieldsObj, JSON_UNESCAPED_UNICODE);

        if ($fieldsString !== false
            && strpos($fieldsString, $email) !== false
            && strpos($fieldsString, $category) !== false) {
            return true;
        }

        return null;
    });

    return reset($filter);
}

/**
 * Busca el reporte (integrado o sostenibilidad) de un inscripto en sesión.
 *
 * Según la categoría elige $_SESSION["integrated_reports"] o
 * $_SESSION["sustainability_reports"] y filtra por email.
 *
 * @param array $attendeeDetails Datos del inscripto (email, category).
 * @return array|null El reporte que coincide, o null si no hay.
 */
function searchReportsData($attendeeDetails)
{
    $integrated = $_SESSION["integrated_reports"] ?? [];
    $sustainability = $_SESSION["sustainability_reports"] ?? [];

    $email    = $attendeeDetails["email"];
    $category = $attendeeDetails["category"];

    if ($category === "Reporte Integrado") {
        $dataToFilter = $integrated;
    } else {
        $dataToFilter = $sustainability;
    }

    $filter = array_filter(
        $dataToFilter,
        function ($obj) use ($email) {
            if ($obj["email"] === $email) {
                return true;
            }
            return null;
        }
    );
    return reset($filter);
}

/**
 * Parsea el JSON de fields de un second form a un array estructurado.
 *
 * Separa por claves numéricas, asigna los primeros N campos a metadatos
 * (name, company, email, category, initiative) y el resto a question_N_title / question_N_value.
 * Filtra campos vacíos, type=html y type=divider.
 *
 * @param string $data            El JSON crudo del campo 'fields'.
 * @param int    $inicioPreguntas Cantidad de campos iniciales reservados para metadata (default 5).
 * @return array Array con metadatos y preguntas.
 */
function formatData($data, $inicioPreguntas = 5)
{
    // Expresión regular para detectar claves numéricas ("0":, "1":, etc.)
    $regex = '/"\d+":/';

    // Separar el string por esas claves
    $objectsArray = preg_split($regex, $data);

    // Eliminar el primer elemento (normalmente vacío o basura inicial)
    array_shift($objectsArray);

    $resultado = [];
    $contadorPreguntas = 1;
    $posicion = 0;

    // Claves normalizadas para los primeros campos
    $metaKeys = [
        'name',
        'company',
        'email',
        'category',
        'initiative',
    ];

    foreach ($objectsArray as $o) {

        // Quitar el último carácter (coma o llave sobrante)
        $trimmed = substr($o, 0, -1);

        // Convertir a JSON válido
        $formatString = json_decode($trimmed, true);

        if ($formatString === null) {
            continue;
        }

        // Filtrar los que no interesan
        if (
            $formatString['name'] === '' ||
            $formatString['type'] === 'html' ||
            $formatString['type'] === 'divider'
        ) {
            continue;
        }

        $value = $formatString['value'] ?? 'Falta completar';

        // Primeros N campos → metadata normalizada
        if ($posicion < $inicioPreguntas) {

            if (isset($metaKeys[$posicion])) {
                $resultado[$metaKeys[$posicion]] = $value;
            }
        } else {
            // Preguntas
            $resultado["question_{$contadorPreguntas}_title"] = $formatString['name'];
            $resultado["question_{$contadorPreguntas}_value"] = $value;
            $contadorPreguntas++;
        }

        $posicion++;
    }

    return $resultado;
}

/**
 * Determina si un inscripto pertenece a una categoría de reporte.
 *
 * @param array $value Datos del inscripto (debe tener clave 'category').
 * @return bool True si category contiene "Reporte".
 */
function isReport($value)
{
    if (! is_array($value) || ! isset($value["category"])) {
        return false;
    }
    return strpos($value["category"], "Reporte") !== false;
}

/**
 * Verifica si un texto es una URL válida.
 *
 * @param string $texto Texto a evaluar.
 * @return bool True si es una URL válida.
 */
function esLink($texto)
{
    $texto = trim($texto);
    // Permite URLs con o sin protocolo
    if (filter_var($texto, FILTER_VALIDATE_URL)) {
        return true;
    }

    return false;
}
