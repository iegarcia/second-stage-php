<?php
/**
 * LoadedPeople - Accordion con el listado de personas cargadas
 *
 * Se muestra colapsado por defecto, al hacer click se expande.
 *
 * @param array  $usuarios    Lista de usuarios (con claves: id, nombre, email, rol, categorias)
 * @param string $toggleId   ID único para el collapse toggle (default: 'loadedPeopleToggle')
 */

if (!isset($toggleId)) {
    $toggleId = 'loadedPeopleToggle';
}
?>

<div class="accordion mt-4" id="accordionLoadedPeople">
    <div class="accordion-item">
        <h2 class="accordion-header" id="headingLoadedPeople">
            <button class="accordion-button <?php echo $collapsed ?? true ? '' : ''; ?>"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#collapseLoadedPeople"
                    aria-expanded="true"
                    aria-controls="collapseLoadedPeople">
                Personas cargadas (<?php echo count($usuarios); ?>)
            </button>
        </h2>
        <div id="collapseLoadedPeople"
             class="accordion-collapse collapse"
             aria-labelledby="headingLoadedPeople"
             data-bs-parent="#accordionLoadedPeople">
            <div class="accordion-body p-0">

                <?php if (empty($usuarios)): ?>
                    <div class="p-3 text-muted">Todavía no se cargó ninguna persona.</div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-striped table-sm mb-0">
                            <thead>
                                <tr>
                                    <th>Nombre</th>
                                    <th>Email</th>
                                    <th>Rol</th>
                                    <th>Categorías</th>
                                    <th class="text-center">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($usuarios as $u): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($u['nombre'], ENT_QUOTES, 'UTF-8'); ?></td>
                                        <td><?php echo htmlspecialchars($u['email'], ENT_QUOTES, 'UTF-8'); ?></td>
                                        <td><?php echo htmlspecialchars(nombreRol($u['rol']), ENT_QUOTES, 'UTF-8'); ?></td>
                                        <td>
                                            <?php if (empty($u['categorias'])): ?>
                                                <span class="text-muted">—</span>
                                            <?php else: ?>
                                                <small><?php echo htmlspecialchars(implode(', ', $u['categorias']), ENT_QUOTES, 'UTF-8'); ?></small>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center">
                                            <!-- Botón editar: lápiz -->
                                            <button type="button"
                                                    class="btn btn-sm btn-warning"
                                                    onclick="abrirModalEditar(<?php echo (int) $u['id']; ?>, '<?php echo htmlspecialchars(addslashes($u['nombre']), ENT_QUOTES, 'UTF-8'); ?>', '<?php echo htmlspecialchars(addslashes($u['email']), ENT_QUOTES, 'UTF-8'); ?>', <?php echo (int) $u['rol']; ?>, <?php echo htmlspecialchars(json_encode($u['categorias']), ENT_QUOTES, 'UTF-8'); ?>)"
                                                    title="Editar">
                                                <svg stroke="currentColor" fill="currentColor" stroke-width="0"
                                                     viewBox="0 0 20 20" height="1em" width="1em"
                                                     xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z"></path>
                                                </svg>
                                            </button>

                                            <!-- Botón eliminar: tacho -->
                                            <button type="button"
                                                    class="btn btn-sm btn-danger"
                                                    onclick="confirmarEliminar(<?php echo (int) $u['id']; ?>, '<?php echo htmlspecialchars(addslashes($u['nombre']), ENT_QUOTES, 'UTF-8'); ?>')"
                                                    title="Eliminar">
                                                <svg stroke="currentColor" fill="currentColor" stroke-width="0"
                                                     viewBox="0 0 24 24" height="1em" width="1em"
                                                     xmlns="http://www.w3.org/2000/svg">
                                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                                          d="M16.5 4.478v.227a48.816 48.816 0 013.878.512.75.75 0 11-.256 1.478l-.209-.035-1.005 13.07a3 3 0 01-2.991 2.77H8.084a3 3 0 01-2.991-2.77L4.087 6.66l-.209.035a.75.75 0 01-.256-1.478A48.567 48.567 0 017.5 4.705v-.227c0-1.564 1.213-2.9 2.816-2.951a52.662 52.662 0 013.369 0c1.603.051 2.815 1.387 2.815 2.951zm-6.136-1.452a51.196 51.196 0 013.273 0C14.39 3.05 15 3.684 15 4.478v.113a49.488 49.488 0 00-6 0v-.113c0-.794.609-1.428 1.364-1.452zm-.355 5.945a.75.75 0 10-1.5.058l.347 9a.75.75 0 101.499-.058l-.346-9zm5.48.058a.75.75 0 10-1.498-.058l-.347 9a.75.75 0 001.5.058l.345-9z">
                                                    </path>
                                                </svg>
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>

            </div>
        </div>
    </div>
</div>