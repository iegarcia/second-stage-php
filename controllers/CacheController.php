<?php
// controllers/CacheController.php
// Endpoints administrativos para gestión del cache de la API.
// Mantener separado de ExportController (responsabilidades distintas).

require_once __DIR__ . '/../services/CacheService.php';

/**
 * Borra todos los archivos de cache de la API (inscriptions, second_forms,
 * integrated_reports, sustainability_reports y meta).
 *
 * POST only, admin-only. Después de borrar, redirige al panel con un
 * flash message de éxito.
 */
function limpiarCacheApi()
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        echo '405 - Método no permitido';
        exit;
    }

    if (! isAdmin()) {
        http_response_code(403);
        echo '403 - Acceso denegado';
        exit;
    }

    try {
        deleteAttendeesCache(null);
    } catch (Throwable $e) {
        error_log('limpiarCacheApi failed: ' . $e->getMessage());
        $_SESSION['flash'] = [
            'type'    => 'error',
            'message' => 'No se pudo borrar el cache: ' . $e->getMessage(),
        ];
        header('Location: ' . BASE_URL . 'panel');
        exit;
    }

    $_SESSION['flash'] = [
        'type'    => 'success',
        'message' => 'Cache de la API borrado. La próxima consulta recargará datos desde el servidor.',
    ];

    header('Location: ' . BASE_URL . 'panel');
    exit;
}
