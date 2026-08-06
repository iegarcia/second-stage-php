<?php
require_once __DIR__ . '/../../controllers/RegistroJuecesController.php';
require_once __DIR__ . '/../../helpers/functions.php';

includeSweetAlert();
// Solo accesible para admin
if (!isAdmin()) {
    header('Location: ' . APP_URL . 'home');
    exit;
}

$resultado  = null;
$categorias = CATEGORIAS_INSCRIPCION;
$mitad      = ceil(count($categorias) / 2);

// Mostrar mensaje flash si existe (proveniente de PRG redirect)
$flash = $_SESSION['flash'] ?? null;
if ($flash) {
    unset($_SESSION['flash']);
    $flashIcon = $flash['type'] === 'success' ? 'success' : 'error';
    showMessage($flash['message'], $flashIcon, '', 2000);
}

// Obtener todos los usuarios, excluir admin del listado
$todosLosUsuarios = Usuario::obtenerTodos();
$usuarios = array_filter($todosLosUsuarios, function ($u) {
    return $u['rol'] !== ROLE_ADMIN;
});
$usuarios = array_values($usuarios); // reindexar

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $resultado = procesarRegistroUsuario($_POST);
    if (!empty($resultado['success'])) {
        // PRG: redirigir para evitar re-envío al recargar
        header('Location: ' . APP_URL . 'registro-jueces-auditores');
        exit;
    }
    // Si hubo error, mostrar mensaje inline (no redirigir)
}

/**
 * Traduce el rol numérico a su nombre legible.
 *
 * @param int $rol ROLE_ADMIN (0), ROLE_JUEZ (1) o ROLE_AUDITOR (2).
 * @return string 'Admin', 'Juez', 'Auditor' o 'Desconocido'.
 */
function nombreRol($rol)
{
    switch ($rol) {
        case ROLE_ADMIN:
            return 'Admin';
        case ROLE_JUEZ:
            return 'Juez';
        case ROLE_AUDITOR:
            return 'Auditor';
        default:
            return 'Desconocido';
    }
}
?>

<div>
    <h2>Registro Jueces / Auditores</h2>
    <p class="text-muted">
        Las personas registradas podrán iniciar sesión y evaluar las inscripciones
        de las categorías que les sean asignadas.
    </p>
    <hr />

    <?php if (!empty($resultado)): ?>
        <div class="alert <?php echo $resultado['success'] ? 'alert-success' : 'alert-danger'; ?>" role="alert">
            <?php echo htmlspecialchars($resultado['message'], ENT_QUOTES, 'UTF-8'); ?>
        </div>
    <?php endif; ?>

    <div class="row justify-content-center">
        <!-- Formulario de alta -->
        <div class="col-lg-6">
            <form method="post" id="form-alta">
                <input type="hidden" name="action" value="crear">

                <div class="mb-3">
                    <label for="rol" class="form-label">¿Qué rol cumple esta persona?</label>
                    <select class="form-select" id="rol" name="rol" required onchange="toggleCategoriasAlta()">
                        <option disabled value="" selected>Seleccione</option>
                        <option value="<?php echo ROLE_JUEZ; ?>">Juez</option>
                        <option value="<?php echo ROLE_AUDITOR; ?>">Auditor</option>
                    </select>
                </div>

                <div class="mb-3">
                    <input type="text" class="form-control" id="nombre" name="nombre" placeholder="Cosme Fulanito" required>
                </div>

                <div class="mb-3">
                    <input type="email" class="form-control" id="email" name="email" placeholder="mail@dominio.com" required>
                </div>

                <div class="mb-3">
                    <input type="password" class="form-control" id="password" name="password" placeholder="******" required>
                </div>

                <div class="mb-3" id="categorias-wrapper" style="display:none;">
                    <label class="form-label">Asignar categorías</label>
                    <hr />
                    <div class="row">
                        <div class="col-md-6">
                            <?php foreach (array_slice($categorias, 0, $mitad) as $cat): ?>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="categorias[]" value="<?php echo htmlspecialchars($cat, ENT_QUOTES, 'UTF-8'); ?>" id="cat-new-<?php echo md5($cat); ?>">
                                    <label class="form-check-label" for="cat-new-<?php echo md5($cat); ?>">
                                        <?php echo htmlspecialchars($cat, ENT_QUOTES, 'UTF-8'); ?>
                                    </label>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <div class="col-md-6">
                            <?php foreach (array_slice($categorias, $mitad) as $cat): ?>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="categorias[]" value="<?php echo htmlspecialchars($cat, ENT_QUOTES, 'UTF-8'); ?>" id="cat-new-<?php echo md5($cat); ?>">
                                    <label class="form-check-label" for="cat-new-<?php echo md5($cat); ?>">
                                        <?php echo htmlspecialchars($cat, ENT_QUOTES, 'UTF-8'); ?>
                                    </label>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <hr />
                </div>
                <button type="submit" class="btn btn-info">Cargar</button>
                <br>
                <a href="<?php echo APP_URL; ?>panel" class="btn btn-primary mt-3">Atrás</a>
            </form>
        </div>
    </div>

    <!-- Accordion con personas cargadas debajo del form -->
    <div class="mt-4">
        <?php
        $loadedPeopleUsuarios = $usuarios;
        include __DIR__ . '/../../components/LoadedPeople.php';
        ?>
    </div>

    <hr />

    <!-- Form oculto para eliminar -->
    <form method="post" id="form-eliminar" style="display:none;">
        <input type="hidden" name="action" value="eliminar">
        <input type="hidden" name="id" id="eliminar-id" value="">
    </form>

    <!-- Modal editar usuario -->
    <div class="modal fade" id="modalEditar" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Editar usuario</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="post" id="form-editar">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="actualizar">
                        <input type="hidden" name="id" id="edit-id" value="">

                        <div class="mb-3">
                            Rol designado: <strong id="edit-rol-display"></strong>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nombre: <strong id="edit-nombre-display"></strong></label>
                            <input type="hidden" name="nombre" id="edit-nombre" value="">
                            <input type="hidden" name="rol" id="edit-rol" value="">
                        </div>

                        <div class="mb-3">
                            <label for="edit-email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="edit-email" name="email" required>
                        </div>

                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" id="reenviar-mail" name="reenviar_mail" value="1">
                            <label class="form-check-label" for="reenviar-mail">Reenviar mail de notificación</label>
                        </div>

                        <div class="mb-3" id="edit-categorias-wrapper">
                            <label class="form-label"><strong>Categoría/s asignada/s</strong></label>
                            <hr />
                            <div id="edit-categorias-checkboxes">
                                <!-- Se llena dinámicamente con JS -->
                            </div>
                            <hr />
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-warning">Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    // Todas las categorías disponibles (para JS)
    const TODAS_CATEGORIAS = <?php echo json_encode($categorias); ?>;
    const MODO_JUEZ = <?php echo ROLE_JUEZ; ?>;
    const MODO_AUDITOR = <?php echo ROLE_AUDITOR; ?>;
    const HALF = Math.ceil(TODAS_CATEGORIAS.length / 2);

    function toggleCategoriasAlta() {
        var rol = document.getElementById('rol').value;
        var wrapper = document.getElementById('categorias-wrapper');
        wrapper.style.display = (rol != '' && rol != MODO_AUDITOR) ? 'block' : 'none';
    }

    function toggleCategoriasEditar() {
        var rol = document.getElementById('edit-rol').value;
        var wrapper = document.getElementById('edit-categorias-wrapper');
        wrapper.style.display = (rol != MODO_AUDITOR) ? 'block' : 'none';
    }

    function confirmarEliminar(id, nombre) {
        Swal.fire({
            title: '¿Eliminar al usuario?',
            text: '"' + nombre + '" será eliminado. Esta acción no se puede deshacer.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            confirmButtonText: 'Eliminar',
            cancelButtonText: 'Cancelar',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('eliminar-id').value = id;
                document.getElementById('form-eliminar').submit();
            }
        });
    }

    function abrirModalEditar(id, nombre, email, rol, categoriasActuales) {
        document.getElementById('edit-id').value = id;
        document.getElementById('edit-nombre').value = nombre;
        document.getElementById('edit-nombre-display').textContent = nombre;
        document.getElementById('edit-email').value = email;
        document.getElementById('edit-rol').value = rol;
        document.getElementById('edit-rol-display').textContent = rol == MODO_JUEZ ? 'Juez' : 'Auditor';

        // Armar checkboxes de categorías (una sola columna)
        var container = document.getElementById('edit-categorias-checkboxes');
        container.innerHTML = '';

        TODAS_CATEGORIAS.forEach(function(cat) {
            var checked = categoriasActuales.includes(cat) ? 'checked' : '';
            var hash = md5(cat);
            var safeValue = cat.replace(/&/g, '&').replace(/"/g, '"').replace(/</g, '<').replace(/>/g, '>');
            var safeLabel = cat.replace(/&/g, '&').replace(/</g, '<').replace(/>/g, '>');
            container.innerHTML +=
                '<div class="form-check">' +
                '<input class="form-check-input" type="checkbox" name="categorias[]" ' +
                'value="' + safeValue + '" id="cat-edit-' + hash + '" ' + checked + '>' +
                '<label class="form-check-label" for="cat-edit-' + hash + '">' +
                safeLabel +
                '</label>' +
                '</div>';
        });

        // Mostrar/ocultar categorías según rol
        toggleCategoriasEditar();

        // Mostrar modal
        var modal = new bootstrap.Modal(document.getElementById('modalEditar'));
        modal.show();
    }

    // polyfill MD5 simple para los id de checkboxes
    function md5(str) {
        var hash = 0;
        for (var i = 0; i < str.length; i++) {
            var char = str.charCodeAt(i);
            hash = ((hash << 5) - hash) + char;
            hash = hash & hash;
        }
        return Math.abs(hash).toString(16);
    }
</script>