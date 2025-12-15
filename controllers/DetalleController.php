<?php

function searchSecondForm($attendeeDetails)
{
    $proposals = $_SESSION["second_forms"];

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

function formatData($data)
{
    // Expresión regular para detectar claves numéricas ("0":, "1":, etc.)
    $regex = '/"\d+":/';

    // Separar el string por esas claves
    $objectsArray = preg_split($regex, $data);

    // Eliminar el primer elemento (normalmente vacío o basura inicial)
    array_shift($objectsArray);

    $results = [];

    // Recorrer cada fragmento
    foreach ($objectsArray as $i => $o) {
        // Quitar el último carácter (coma o llave sobrante)
        $trimmed = substr($o, 0, -1);

        // Convertir a JSON válido (si es posible)
        $formatString = json_decode($trimmed, true);

        // Si no se pudo decodificar, saltar al siguiente
        if ($formatString === null) {
            continue;
        }

        // Filtrar los que no interesan
        if (
            $formatString['name'] !== '' &&
            $formatString['type'] !== 'html' &&
            $formatString['type'] !== 'divider'
        ) {
            // Agregar al resultado con valor por defecto
            $results[] = [
                'idx'   => $i,
                'name'  => $formatString['name'],
                'value' => $formatString['value'] ?? 'Falta completar',
            ];
        }
    }

    // Devolver el array final
    return $results;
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
