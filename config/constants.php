<?php

/**
 * Constantes de la aplicación
 *
 * Roles de usuario
 */

// BASE_URL detectada automáticamente desde la ruta del script.
// Funciona en cualquier subcarpeta del hosting sin necesidad de hardcodear el nombre.
if (! defined('BASE_URL')) {
    $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
    define('BASE_URL', rtrim($scriptDir, '/') . '/');
}
if (! defined('BASE_PATH')) {
    define('BASE_PATH', str_replace('\\', '/', dirname(__DIR__) . '/'));
}

// APP_URL es la URL base para LINKS INTERNOS de navegacion.
// A diferencia de BASE_URL (que apunta a la carpeta), APP_URL apunta a index.php,
// necesario en hostings donde mod_rewrite/.htaccess esta bloqueado.
// Ej: APP_URL/login en lugar de BASE_URL/login -> /sistema-evaluaciones/index.php/login
if (! defined('APP_URL')) {
    define('APP_URL', BASE_URL . 'index.php/');
}

define('ROLE_ADMIN', 0);
define('ROLE_JUEZ', 1);
define('ROLE_AUDITOR', 2);

/**
 * IDs de formularios
 */
define('FORM_INSCRIPCIONES', '2768');
define('REPORTE_SOSTENIBILIDAD', '3458');
define('REPORTE_INTEGRADO', '3491');
define('REPORTE_INNOVACION', '2784');

/**
 * Estados de evaluación
 */
define('ESTADO_NUEVO', 'Habilitado');
define('ESTADO_EN_PROCESO', 'En proceso');
define('ESTADO_EVALUADO', 'Cerrada');

/**
 * Tipos de guardado
 */
define('GUARDADO_PARCIAL', 1);
define('GUARDADO_FINAL', 0);

/**
 * Categorías de inscripción (para asignación de jueces)
 */
define('CATEGORIAS_INSCRIPCION', [
    'Grandes Empresas',
    'PYMES - Mediana',
    'PYMES - Pequeña',
    'Microemprendimientos',
    'ONGs - Fundaciones Empresarias / Miembros de redes globales',
    'ONGs - Otras',
    'Sector Público',
    'Proyectos Mixtos',
    'Reporte de Sostenibilidad - Aplica a organizaciones que reporten hace 3 años máximo (o 4 años si el reporte fuese bienal)',
    'Reporte Integrado',
]);
