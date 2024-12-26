<?php

require_once "ApiController.php";
require_once "./models/Usuario.php";

if (!isset($_SESSION['attendees'])) {
 // Si no están en la sesión, obtenerlos desde la API
 getData();
}

$user = new Usuario("Administrador", "premiosostenibilidad.britcham@gmail.com", "123456", 0, ["PYMES"]);

$_SESSION["user"] = $user;

function getDataByCategory()
{
 $data           = $_SESSION['inscriptions'];
 $userCategories = $_SESSION["user"]->getCategories();

 $reportsByCategory = array_filter($data, function ($a) use ($userCategories) {
  return in_array($a['category'], $userCategories);
 });

 return $reportsByCategory;
}
