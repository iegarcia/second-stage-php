<?php
require_once __DIR__ . '/../controllers/HomeController.php';
include_once __DIR__ . '/../services/db.php';

// Verificar si hay error en la API
$apiError = !isset($_SESSION['attendees']) || empty($_SESSION['attendees']);

if (!$apiError) {
    $attendees = getDataByCategory();
} else {
    $attendees = [];
}

// Obtener categorías únicas
$categorias = array_unique(array_column($attendees, 'category'));
sort($categorias);

// Filtrar por categoría si viene el parámetro
$categoriaFiltro = isset($_GET['categoria']) ? $_GET['categoria'] : '';
if (!empty($categoriaFiltro)) {
    $attendees = array_filter($attendees, function($a) use ($categoriaFiltro) {
        return $a['category'] === $categoriaFiltro;
    });
}
?>

<div class="container">
    <div class="mt-5" style="background-color: white;">
        <img src="<?php echo BASE_URL; ?>assets/img/logo_blanco.png" alt="logo" width="100%" />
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
                    <tr>
                        <td>
                            <a href="<?php echo BASE_URL ?>detalle/<?php echo $value["id"]; ?>"><?php echo $value['name']; ?></a>
                        </td>
                        <td><?php echo $value['initiative']; ?></td>
                        <td><?php echo $value['company']; ?></td>
                        <td><?php echo $value['category']; ?></td>
                        <td class="text-center">
                            <?php if (esAptoEvaluacion($value)): ?>
                                <span>✔</span>
                            <?php else: ?>
                                <span>❌</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <?php
                            $estado = obtenerEstadoEvaluacion($value);
                            if ($estado === 'Evaluado'): ?>
                                <strong><span class="text-danger">Cerrada</span></strong>
                            <?php elseif ($estado === 'En proceso'): ?>
                                <strong><span class="text-warning">En proceso</span></strong>
                            <?php else: ?>
                                <strong><span class="text-success">Abierta</span></strong>
                            <?php endif; ?>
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