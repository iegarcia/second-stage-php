<?php
 require_once __DIR__ . '/../../helpers/functions.php';

 // Solo accesible para admin
 if (! isAdmin()) {
 header('Location: ' . APP_URL . 'home');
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
                <a href="<?php echo APP_URL; ?>registro-jueces-auditores" class="text-decoration-none text-light">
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
                <a href="<?php echo APP_URL; ?>ranking" class="text-decoration-none text-light">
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
        <div class="alert alert-primary" role="alert">
            <p class="text-center">En esta sección se encuentran los elementos para el mantenimiento del sistema.</p>
            <ul>
                <li><strong>Resguardo de información (backup): </strong>Genera un archivo comprimido con los puntajes almacenados de las evaluaciones (recomendado en caso de borrado)</li>
                <li><strong>Borrar base de datos: </strong>Borra los datos guardados de las evaluaciones</li>
                <li><strong>Borrar cache: </strong>Borra los datos almacenados de las inscripciones. Trae información actualizada, si la hay</li>
                <li><strong>Restablecer sistema: </strong>"Reinicia" el sistema. Borra todo! Da la opción de volver a crearlo. <strong>PRECAUCIÓN!</strong></li>
            </ul>
            <p class="text-center"><strong>Proceda con precaución!</strong></p>
        </div>
        <div class="d-flex justify-content-center gap-2 flex-wrap">
            <a href="<?php echo APP_URL; ?>exportar-backup" class="btn btn-dark">Exportar datos (ZIP)</a>
            <button type="button" id="btnLimpiarCache" class="btn btn-warning">Borrar cache</button>
            <button type="button" id="btnLimpiarBD" class="btn btn-danger">Borrar base de datos</button>
            <div class="dropdown">
                <button class="btn btn-secondary dropdown-toggle" type="button" id="dropdownSetup" data-bs-toggle="dropdown" aria-expanded="false">
                    Restablecer sistema
                </button>
                <ul class="dropdown-menu" aria-labelledby="dropdownSetup">
                    <li>
                        <a class="dropdown-item" href="<?php echo APP_URL; ?>crear-estructura">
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
<a href="<?php echo APP_URL; ?>home" class="btn btn-info">Volver</a>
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
                postSubmit('<?php echo APP_URL; ?>limpiar-base-datos');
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
                postSubmit('<?php echo APP_URL; ?>drop-tablas');
            }
        });
    });

    document.getElementById('btnLimpiarCache')?.addEventListener('click', function() {
        Swal.fire({
            title: '¿Borrar cache?',
            html: 'Se eliminarán los archivos de cache de inscripciones y reportes.<br><br>La próxima consulta recargará los datos directamente desde el servidor (más lento en esa primera carga).',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#f0ad4e',
            confirmButtonText: 'Borrar cache',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                postSubmit('<?php echo APP_URL; ?>limpiar-cache');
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