<?php
require_once __DIR__ . '/../../helpers/functions.php';

// Solo accesible para admin
if (!isAdmin()) {
    header('Location: ' . BASE_URL);
    exit;
}

$flash = $_SESSION['flash'] ?? null;
if ($flash) {
    unset($_SESSION['flash']);
}
?>

<div>
    <h2 class="text-center">Panel de control del administrador</h2>
    <hr />

    <div class="row justify-content-around">
        <!-- Asignar Jueces y auditores -->
        <div class="col-md-3 mb-3">
            <div class="card text-white bg-warning h-100">
                <a href="<?php echo BASE_URL; ?>registro-jueces-auditores" class="text-decoration-none text-light">
                    <div class="card-body">
                        <h5 class="card-title">Asignar Jueces y auditores</h5>
                        <p class="card-text">Elija las personas encargadas de evaluar las propuestas</p>
                    </div>
                </a>
            </div>
        </div>

        <!-- Ranking de categorías -->
        <div class="col-md-3 mb-3">
            <div class="card text-white bg-info h-100">
                <a href="<?php echo BASE_URL; ?>ranking" class="text-decoration-none text-light">
                    <div class="card-body">
                        <h5 class="card-title">Ranking de categorías</h5>
                        <p class="card-text">Visualice cómo va avanzando la evaluación</p>
                    </div>
                </a>
            </div>
        </div>
    </div>

    <hr />

    <!-- Zona de peligro -->
    <div class="border border-2 border-danger p-3">
        <h3 class="text-center">Zona de peligro</h3>
        <hr />
        <div class="alert alert-primary text-center" role="alert">
            Esta sección incluye lo relacionado a manipulación de la base de datos. <strong>Proceda con precaución!</strong>
        </div>
        <div class="d-flex justify-content-center gap-2 flex-wrap">
            <a href="<?php echo BASE_URL; ?>exportar-backup" class="btn btn-success">Exportar datos (ZIP)</a>
            <button type="button" id="btnLimpiarBD" class="btn btn-danger">Borrar base de datos</button>
            <div class="dropdown">
                <button class="btn btn-secondary dropdown-toggle" type="button" id="dropdownSetup" data-bs-toggle="dropdown" aria-expanded="false">
                    Restablecer sistema
                </button>
                <ul class="dropdown-menu" aria-labelledby="dropdownSetup">
                    <li>
                        <a class="dropdown-item" href="<?php echo BASE_URL; ?>database/setup.php?accion=crear&redirect=panel">
                            Crear estructura base de datos
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" id="btnDrop">
                            Borrar tablas
                        </a>
                    </li>
                </ul>
            </div>


        </div>
    </div>
</div>

<br />
<a href="<?php echo BASE_URL; ?>" class="btn btn-info">Volver</a>
</div>

<?php if ($flash): ?>
    <?php $flashIcon = $flash['type'] === 'success' ? 'success' : 'error'; ?>
    <?php showMessage($flash['message'], $flashIcon, null, 3000); ?>
<?php else: ?>
    <?php includeSweetAlert(); ?>
<?php endif; ?>

<script>
    document.getElementById('btnLimpiarBD')?.addEventListener('click', function() {
        Swal.fire({
            title: '¿Borrar base de datos?',
            html: 'Se eliminarán <strong>todas las evaluaciones, mencionas y puntuajes</strong>.' +
                '<br><br><strong>Esto es irreversible.</strong>',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            confirmButtonText: 'Borrar',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                postSubmit('<?php echo BASE_URL; ?>limpiar-base-datos');
            }
        });
    });

    document.getElementById('btnDrop')?.addEventListener('click', function() {
        Swal.fire({
            title: '¿Borrar estructura?',
            html: 'Esto es un <strong>borrado masivo de la base de datos</strong>. <br/> No solo los datos se eliminaran, también las tablas de la base de datos y tendrá que recrearlas para que el sistema funcione. <strong>USAR CON PRECAUCIÓN!!!</strong>',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            confirmButtonText: 'Borrar',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                postSubmit('<?php echo BASE_URL; ?>drop-tablas');
            }
        });
    });

    function postSubmit(url) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = url;
        document.body.appendChild(form);
        form.submit();
    }
</script>