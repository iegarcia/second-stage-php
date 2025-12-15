<?php

require_once "ApiController.php";
require_once "./models/Usuario.php";

if (!isset($_SESSION['attendees'])) {
    // Si no están en la sesión, obtenerlos desde la API
    getData();
}

// Guardar solo los datos del usuario en sesión
$_SESSION["user"] = [
    "name" => "Administrador",
    "email" => "premiosostenibilidad.britcham@gmail.com",
    "password" => "123456",
    "role" => 0,
    "categories" => []
];

function getDataByCategory()
{
    $data           = $_SESSION['inscriptions'];
    $userCategories = $_SESSION["user"]->getCategories();

    $reportsByCategory = array_filter($data, function ($a) use ($userCategories) {
        return in_array($a['category'], $userCategories);
    });

    return $reportsByCategory;
}
