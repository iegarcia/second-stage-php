<?php
require_once __DIR__ . '/../controllers/HomeController.php';
include_once __DIR__ . '/../services/db.php';

// Verificar si hay error en la API
$apiError = ! isset($_SESSION['inscriptions']) || empty($_SESSION['inscriptions']);

if (! $apiError) {
    $attendees = getDataByCategory();
} else {
    $attendees = [];
}
?>

<div class="container">
    <div class="mt-5" style="background-color: white;">
        <img src="https://premiosostenibilidad.com.ar/wp-content/uploads/2025/05/INSCRIPCIONES-1536x384.webp" alt=" logo" width="100%" />
        <hr />
        <h2 class="text-center text-decoration-underline mt-3">Empresas inscriptas</h2>
        <hr />
        <br />
    </div>

    <!-- Spinner mientras se obtienen datos (no se usa actualmente, se carga sincrónicamente) -->
    <!-- <div class="d-flex text-light spinner-container mt-4">
        <div class="spinner-border mt-4 spinner-size" role="status">
            <span class="visually-hidden">Loading...</span>
        </div>

        <h4 class="text-dark mt-3 mb-3">
            Obteniendo datos. Por favor espere...
        </h4>
    </div> -->

    <!-- Condicional para mostrar datos de inscriptions -->
    <div class="table-responsive">
        <!-- Botón Export si se habilita -->
        <!-- Aquí iría el código de exportar si 'enable' está activado -->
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

                    if ($estado === 'Evaluado') {
                        $estadoClase = 'bg-danger';
                        $estadoTexto = 'Cerrada';
                    } elseif ($estado === 'En proceso') {
                        $estadoClase = 'bg-warning';
                        $estadoTexto = 'En proceso';
                    } else {
                        $estadoClase = 'bg-success';
                        $estadoTexto = 'Abierta';
                    }
                    ?>
                    <tr>
                        <td>
                            <a class="text-danger" href="<?php echo htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8'); ?>detalle/<?php echo (int) $value['id']; ?>">
                                <?php echo htmlspecialchars($value['name'] ?? '', ENT_QUOTES, 'UTF-8'); ?>
                            </a>
                        </td>
                        <td><?php echo htmlspecialchars($value['initiative'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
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

    <?php if (isset($_GET['mensaje'])): ?>
        <script type="module">
            const mensaje = '<?php echo $_GET['mensaje']; ?>';
            if (mensaje === 'enviado') {
                showMessage('¡Evaluación enviada! Los datos fueron guardados correctamente. La evaluación está cerrada y no puede ser modificada.', 'success');
            } else if (mensaje === 'borrador') {
                showMessage('Borrador guardado. Los datos fueron guardados como borrador. Podés continuar la evaluación cuando lo necesites.', 'info');
            }
        </script>
    <?php endif; ?>
</div>