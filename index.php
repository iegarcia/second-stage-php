<?php
session_start();
// Incluir archivos de componentes básicos
include_once "pageStart.php";

$page = $_GET['page'] ?? 'home'; // Por defecto, carga 'home'

$page = preg_replace('/[^a-zA-Z0-9\/_-]/', '', $page);

$id = null;
if (preg_match('/^detalle\/(\d+)$/', $page, $matches)) {
 // Si la URL tiene el formato detalle/ID
 $page = 'detalle'; // El archivo que vas a incluir
 $id   = $matches[1]; // El ID extraído de la URL
}

// Ruta al archivo correspondiente
$pageFile = "pages/$page.php";

// Comprobar si el archivo existe
if (file_exists($pageFile)) {
 include $pageFile;
} else {
 include 'pages/errors/404.php'; // Página de error si no existe
}

// include_once "./pages/Home.php";

include_once "pageEnd.php";
