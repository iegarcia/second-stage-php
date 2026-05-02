<?php

require_once __DIR__ . '/ApiController.php';

// Garantizar que los datos de sesión estén disponibles
if (empty($_SESSION['attendees'])) {
    getData();
}

function searchSecondForm($attendeeDetails)
{
    $proposals = $_SESSION["second_forms"];
    // Si no hay formularios de segunda instancia, retornar null
    if (empty($proposals)) {
        return null;
    }
    
    $email    = $attendeeDetails["email"];
    $category = $attendeeDetails["category"];

    $filter = array_filter($proposals, function ($obj) use ($email, $category) {

        // Decodificar el campo JSON en un objeto PHP
        $fieldsObj    = json_decode($obj->fields, true);
        $fieldsString = json_encode($fieldsObj, JSON_UNESCAPED_UNICODE);

        // Buscar si el correo electrónico y la categoría están en la cadena
        if (strpos($fieldsString, $email) !== false && strpos($fieldsString, $category) !== false) {
            return true;
        }

        return null;
    });

    return reset($filter);
}

function searchReportsData($attendeeDetails)
{
    $integrated = $_SESSION["integrated_reports"];
    $sustainability = $_SESSION["sustainability_reports"];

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

function isReport($value)
{
    return strpos($value["category"], "Reporte") !== false;
}

function esLink($texto)
{
    $texto = trim($texto);
    // Permite URLs con o sin protocolo
    if (filter_var($texto, FILTER_VALIDATE_URL)) {
        return true;
    }

    return false;
}
