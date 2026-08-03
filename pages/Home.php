<?php
 require_once __DIR__ . '/../controllers/HomeController.php';
 require_once __DIR__ . '/../components/AuthHelper.php';
 require_once __DIR__ . '/../config/constants.php';
 require_once __DIR__ . '/../helpers/functions.php';
 include_once __DIR__ . '/../services/db.php';

 // Verificar si hay error en la API
 $apiError = ! isset($_SESSION['inscriptions']) || empty($_SESSION['inscriptions']);

 if (! $apiError) {
 $attendees = getDataByCategory();
 } else {
 $attendees = [];
 }

 // Pseudo-backup: admin y auditor ven el botón de export (igual que en React)
 $canExport = isAdmin() || isAuditor();

 // Flash messages (e.g., ZIP sin datos)
 $flash = $_SESSION['flash'] ?? null;
 if ($flash) {
 unset($_SESSION['flash']);
 }
?>

<div class="container">
    <div class="mt-3" style="background-color: white;">
        <img src="https://premiosostenibilidad.com.ar/wp-content/uploads/2025/05/INSCRIPCIONES-1536x384.webp" alt=" logo" width="100%" />
        <hr />
        <h2 class="text-center text-decoration-underline mt-3">Empresas inscriptas</h2>
        <hr />
        <br />
    </div>
    <?php
     require_once __DIR__ . '/../services/CacheService.php';
     $cacheMeta = loadAttendeesMeta();
     $inscCount = count($_SESSION['inscriptions'] ?? []);
     $lastCheck = $_SESSION['attendees_checked_at'] ?? 0;
     $cacheDate = $cacheMeta ? date('d/m H:i', $cacheMeta['fetched_at'] ?? 0) : '—';
     $apiCount  = $cacheMeta['count'] ?? '—';
    ?>
    <?php if (isAdmin()): ?>
        <div class="alert alert-info small py-1 mb-0 text-center" style="font-size:0.8rem;">
            Cantidad de inscritos <strong><?php echo $inscCount ?></strong> |
            API devolvió <strong><?php echo $apiCount ?></strong> |
            Cache desde <strong><?php echo $cacheDate ?></strong>
            <?php if ($lastCheck > 0): ?>
                | <span>Último check contra API: </span>
                <abbr title="Último check contra API"> <strong><?php echo date('d/m H:i', $lastCheck) ?></strong></abbr>
            <?php endif; ?>
        </div>
    <?php endif; ?>
    <!-- Condicional para mostrar datos de inscriptions -->
    <div class="table-responsive">
        <?php if ($flash): ?>
            <?php $flashIcon = $flash['type'] === 'success' ? 'success' : ($flash['type'] === 'warning' ? 'warning' : 'info'); ?>
            <?php showMessage($flash['message'], $flashIcon, null, 3000); ?>
        <?php endif; ?>
        <?php if ($canExport): ?>
            <a href="<?php echo BASE_URL; ?>exportar-backup" class="btn btn-danger mt-3 mb-3">
                Exportar datos a excel
            </a>
        <?php endif; ?>
        <table class="table table-striped table-bordered table-hover">
            <thead>
                <tr class="text-center">
                    <th>Nombre</th>
                    <th>Iniciativa</th>
                    <th>Empresa</th>
                    <th>Categoría</th>
                    <th>¿Apto evaluación?</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($attendees as $value): ?>
                    <?php
                     $estado = obtenerEstadoEvaluacion($value);

                     if ($estado === ESTADO_EVALUADO) {
                      $estadoClase = 'bg-danger';
                      $estadoTexto = 'Cerrada';
                     } elseif ($estado === ESTADO_EN_PROCESO) {
                      $estadoClase = 'bg-warning';
                      $estadoTexto = ESTADO_EN_PROCESO;
                     } else {
                      $estadoClase = 'bg-success';
                      $estadoTexto = ESTADO_NUEVO;
                     }
                    ?>
                    <tr>
                        <td>
                            <a class="text-danger" href="<?php echo htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8'); ?>detalle/<?php echo (int) $value['id']; ?>">
                                <?php echo htmlspecialchars($value['name'] ?? '', ENT_QUOTES, 'UTF-8'); ?>
                            </a>
                        </td>
                        <td title="<?php echo htmlspecialchars($value['initiative'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars(shortText($value['initiative'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars($value['company'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars($value['category'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                        <td class="text-center">
                            <?php if (esAptoEvaluacion($value)): ?>
                                <span>✔</span>
                            <?php else: ?>
                                <span>❌</span>
                            <?php endif; ?>
                        </td>
                        <td class="<?php echo htmlspecialchars($estadoClase, ENT_QUOTES, 'UTF-8'); ?>">
                            <strong><span class="text-light"><?php echo htmlspecialchars($estadoTexto, ENT_QUOTES, 'UTF-8'); ?></span></strong>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- Alerta de error si la API no devolvió datos -->
    <?php if ($apiError): ?>
        <div class="alert alert-danger" role="alert">
            <strong>Error:</strong> No se pudieron obtener los datos del servidor.
            Por favor, intente nuevamente en unos minutos. Si el problema persiste, contacte al administrador.
        </div>
    <?php endif; ?>

</div>