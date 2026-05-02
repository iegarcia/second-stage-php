<?php
require_once __DIR__ . '/../services/db.php';
require_once __DIR__ . '/ApiController.php';
require_once __DIR__ . '/../models/Formulario.php';

if (empty($_SESSION['attendees'])) {
    getData();
}

function getDetails($details) {
    $data = array();
    $test = json_decode($details, true);
    
    if (!is_array($test)) {
        return array(
            "people" => "Desconocido",
            "initiative" => "Sin nombre",
            "category" => "Sin categoría"
        );
    }

    $persona = isset($test["1"]["value"]) ? $test["1"]["value"] : "Desconocido";
    $empresa = isset($test["2"]["value"]) ? $test["2"]["value"] : "";
    $iniciativa = isset($test["4"]["value"]) ? $test["4"]["value"] : "Sin nombre";
    $categoria = isset($test["35"]["value"]) ? $test["35"]["value"] : "Sin categoría";

    array_push($data, array(
        "people" => trim($persona . ' ' . $empresa),
        "initiative" => $iniciativa,
        "category" => $categoria
    ));

    return reset($data);
}

function getFormularioModel() {
    global $pdo;
    return new Formulario($pdo);
}

function getDatosGuardados($persona, $iniciativa, $juez) {
    $modelo = getFormularioModel();
    return $modelo->obtenerPorClave($persona, $iniciativa, $juez);
}

function procesarFormulario($formData) {
    $modelo = getFormularioModel();
    return $modelo->guardar($formData);
}
