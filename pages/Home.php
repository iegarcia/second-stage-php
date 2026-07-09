<?php
require_once __DIR__ . '/../controllers/HomeController.php';
// include_once __DIR__ . '/../components/ExportButton.php';
include_once __DIR__ . '/../services/db.php';
// include_once __DIR__ . '/../services/api.php';
// include_once __DIR__ . '/../assets/js/functions.js';
$attendees = $_SESSION["inscriptions"];
// var_dump($_SERVER);
?>

<div class="container">
    <div class="mt-5" style="background-color: white;">
        <img src="<?php echo BASE_URL; ?>assets/img/logo_blanco.png" alt="logo" width="100%" />
        <hr />
        <h2 class="text-center text-decoration-underline mt-3">Empresas inscriptas</h2>
        <hr />
        <br />
    </div>

    <!-- Condicional para verificar si inscriptions está vacío -->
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
                    </tr>
                <?php endforeach; ?>
                <!-- <td>
                        <a class="text-danger" href="/item/entry_id">
                            nombre
                        </a>
                    </td> -->
                <!-- <td>shortText(d.initiative)</td>
                    <td>shortText(d.business)</td>
                    <td>shortText(d.category)</td>
                    <td class="text-center">isAvailable(d.email + d.category)</td> -->
                <!-- <td class="text-center bg-info text-light">
                        <strong>En proceso</strong>
                    </td> -->
                </tr>
                <!-- Repetir el bloque <tr> por cada inscripción -->
            </tbody>
        </table>
    </div>

    <!-- Condicional para mostrar alerta de error -->
    <!-- <div class="alert alert-danger" role="alert">
        Ocurrió un error al obtener los registros, refresque la pagina e intente nuevamente.
    </div> -->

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