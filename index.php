<?php
session_start();

// Incluir constantes de la aplicación (define BASE_URL con guard)
require_once __DIR__ . '/config/constants.php';

// Incluir conexión a BD (define $pdo global)
require_once __DIR__ . '/services/db.php';

// Incluir helpers de autenticación y roles
require_once __DIR__ . '/components/ProtectedRoutes.php';
require_once __DIR__ . '/components/AuthHelper.php';

// Obtener página: soporta ?page=, PATH_INFO (/index.php/login) y URL limpia (/login) como fallback.
if (! isset($_GET['page']) && ! empty($_SERVER['PATH_INFO'])) {
    $pathInfo = trim($_SERVER['PATH_INFO'], '/');
    if ($pathInfo !== '') {
        if (preg_match('/^([a-zA-Z0-9_-]+)\/(\d+)$/', $pathInfo, $m)) {
            $_GET['page'] = $m[1];
            $_GET['id']   = $m[2];
        } else {
            $_GET['page'] = $pathInfo;
        }
    }
}

$page = $_GET['page'] ?? 'home';

$page = rtrim($page, '/');
$page = preg_replace('/[^a-zA-Z0-9\/_-]/', '', $page);

// Si es exportar-ranking, ejecutar y devolver PDF (sin partials, antes de output)
if ($page === 'exportar-ranking') {
    require_once __DIR__ . '/controllers/ExportController.php';
    exportarRankingPDF();
    exit;
}

// Si es exportar-backup, generar ZIP (sin partials, antes de output)
if ($page === 'exportar-backup') {
    require_once __DIR__ . '/controllers/ExportController.php';
    exportarBackupZIP();
    exit;
}

// Si es limpiar-base-datos, truncar eval tables (POST only, admin-only, sin partials)
if ($page === 'limpiar-base-datos' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once __DIR__ . '/controllers/ExportController.php';
    limpiarBaseDatos();
}

// Si es drop-tablas, DROP eval tables (POST only, admin-only, sin partials)
if ($page === 'drop-tablas' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once __DIR__ . '/controllers/ExportController.php';
    require_once __DIR__ . '/database/setup.php';
    ejecutarDropEval();
}

// Si es limpiar-cache, borrar archivos de cache de la API (POST only, admin-only)
if ($page === 'limpiar-cache' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once __DIR__ . '/controllers/CacheController.php';
    limpiarCacheApi();
}

// Si es crear-estructura, CREATE TABLE IF NOT EXISTS (admin-only, sin partials)
if ($page === 'crear-estructura') {
    require_once __DIR__ . '/database/setup.php';
    ejecutarCrearEstructura();
}

// Pre-chequeos antes de pageStart.php para evitar "headers already sent"

// Si entra a /login ya logueado, redirigir al home
if ($page === 'login' && isLoggedIn()) {
    header('Location: ' . APP_URL . 'home');
    exit;
}

// Si hace POST a /login, procesar antes de pageStart.php
if ($page === 'login' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once __DIR__ . '/controllers/LoginController.php';
    $resultado = procesarLogin($_POST);

    if ($resultado['success'] && $resultado['redirect']) {
        header('Location: ' . $resultado['redirect']);
        exit;
    }

    // Login falló: guardar mensaje en flash y redirigir al login
    $_SESSION['flash'] = [
        'type'    => 'error',
        'message' => $resultado['message'],
    ];
    header('Location: ' . APP_URL . 'login');
    exit;
}

// Incluir archivos de componentes básicos (partials)
include_once __DIR__ . "/partials/pageStart.php";

$id = isset($_GET['id']) ? (int) $_GET['id'] : null;
// Soportar rutas del tipo 'page/ID' (ej: detalle/809, formulario/809)
if (preg_match('/^([a-zA-Z0-9_-]+)\/(\d+)$/', $page, $matches)) {
    // extrae el nombre de la página y el id
    $page = $matches[1];
    $id   = (int) $matches[2];
}

// Mapeo de rutas a archivos
$routes = [
    'home'           => 'Home',
    'detalle'        => 'Detalle',
    'formulario'     => 'Formulario',
    'sostenibilidad' => 'reports/ReporteSostenibilidad',
    'integrado'      => 'reports/ReporteIntegrado',
    'login'          => 'auth/Login',
    'cambiar-clave' => 'auth/ChangePassword',
    'logout'         => 'auth/Logout',
    'panel'          => 'admin/Panel',
    'registro-jueces-auditores' => 'admin/RegistroJuecesAuditores',
    'ranking'        => 'admin/RankingCategorias',
];

// Ruta al archivo correspondiente (resuelta con realpath para evitar LFI)
$pagesDir = realpath(__DIR__ . '/pages');

// // Verificar si es una ruta mapeada
if (isset($routes[$page])) {
    $pageFile = __DIR__ . "/pages/" . $routes[$page] . ".php";
} else {
    $pageFile = __DIR__ . "/pages/$page.php";
}

$real = realpath($pageFile);

if ($real && $pagesDir && strpos($real, $pagesDir) === 0 && is_file($real)) {
    // Páginas públicas (no requieren login)
    $publicPages = ['login', 'logout'];

    // Si la página no es pública, verificar autenticación
    if (!in_array($page, $publicPages)) {
        requireAuth();
    }

    include $real;
} else {
    include __DIR__ . '/pages/Page404.php';
}

include_once __DIR__ . "/partials/pageEnd.php";
