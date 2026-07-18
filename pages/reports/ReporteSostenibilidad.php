<?php
require_once __DIR__ . '/../../controllers/SostenibilidadController.php';
require_once __DIR__ . '/../../helpers/functions.php';

// Obtener datos del postulante + datos guardados (delegado al controller)
$attendeeData = getSostenibilidadData($id);

// Verificar si ya está cerrado (no se puede modificar)
$estaCerrado  = isset($attendeeData['cerrado']) && $attendeeData['cerrado'] == 1;
$disabledAttr = (puedeEditar() && ! $estaCerrado) ? '' : 'disabled';

// Variable para mensaje de confirmación
$mensajeExito = null;

// Procesar POST solo si no está cerrado
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ! $estaCerrado) {
    // Preparar datos para guardar
    if (isset($_POST["parcial"])) {
        $_POST["cerrado"] = 0;
    } else {
        $_POST["cerrado"] = 1;
    }
    $_POST["juez"]                         = $_SESSION["user"]["name"];
    $_POST["persona_empresa_organizacion"] = $attendeeData["persona_empresa_organizacion"];
    $_POST["nombre_anio_reporte"]          = $attendeeData["nombre_anio_reporte"];
    $_POST["categoria"]                    = "Reporte de Sostenibilidad - Aplica a organizaciones que reporten hace 3 años máximo (o 4 años si el reporte fuese bienal)";

    // Guardar en BD (delegado al controller)
    $resultado = procesarSostenibilidad($_POST);

    // Si guardó correctamente, mostrar mensaje y redirigir
    if ($resultado['success']) {
        $mensajeExito = $resultado['tipo'];
    }
}

?>

<div class="form-container">
    <div class="logo-container">
        <img src="https://premiosostenibilidad.com.ar/wp-content/uploads/2025/05/INSCRIPCIONES-1536x384.webp" alt="Logo" width="100%">
    </div>

    <div class="form-header">
        <h6 class="form-header-title">PREMIO BRITCHAM ARGENTINA AL LIDERAZGO SOSTENIBLE 2023</h6>
        <h6 class="form-header-title"><strong>Planilla de Evaluación - REPORTE DE SOSTENIBILIDAD</strong></h6>
    </div>

    <table class="table table-bordered">
        <tbody>
            <tr>
                <td><label>NOMBRE EMPRESA/ORGANIZACIÓN:</label></td>
                <td><?php echo htmlspecialchars($attendeeData["persona_empresa_organizacion"] ?? "") ?></td>
            </tr>
            <tr>
                <td><label>NOMBRE/AÑO REPORTE:</label></td>
                <td><?php echo htmlspecialchars($attendeeData["nombre_anio_reporte"] ?? "Cargando...") ?></td>
            </tr>
        </tbody>
    </table>

    <!-- Mensajes informativos -->
    <?php mostrarEstado($estaCerrado, $attendeeData); ?>

    <form action="" method="post" id="formSostenibilidad">
        <table class="table table-bordered align-middle">
            <thead class="table-dark">
                <tr>
                    <th>CRITERIOS DE EVALUACIÓN</th>
                    <th class="text-center" style="width: 120px;">Intervalo</th>
                    <th class="text-center" style="width: 100px;">Puntaje</th>
                </tr>
            </thead>
            <tbody>
                <!-- 1. Carta de Gerencia -->
                <tr>
                    <td>
                        <strong>Carta de Gerencia General</strong> sobre la visión estratégica
                    </td>
                    <td class="text-center">0-1</td>
                    <td>
                        <select name="carta_gerencia_general" class="form-select puntaje" <?php echo $disabledAttr; ?> data-max="1">
                            <option value="">Seleccione</option>
                            <option value="1" <?php echo isSelected('carta_gerencia_general', '1', $attendeeData) ?>>SI</option>
                            <option value="0" <?php echo isSelected('carta_gerencia_general', '0', $attendeeData) ?>>NO</option>
                        </select>
                    </td>
                </tr>

                <!-- 2. Uso de lineamientos -->
                <tr>
                    <td>
                        <strong>Uso de lineamientos reconocidos mundialmente</strong> (ej. GRI/IIRC)
                    </td>
                    <td class="text-center">0-1</td>
                    <td>
                        <select name="uso_lineamientos" class="form-select puntaje" <?php echo $disabledAttr; ?> data-max="1">
                            <option value="">Seleccione</option>
                            <option value="1" <?php echo isSelected('uso_lineamientos', '1', $attendeeData) ?>>SI</option>
                            <option value="0" <?php echo isSelected('uso_lineamientos', '0', $attendeeData) ?>>NO</option>
                        </select>
                    </td>
                </tr>

                <!-- 3. Aplicación metodología GRI -->
                <tr>
                    <td>
                        <strong>Aplicación nueva metodología de Estándares GRI</strong>
                    </td>
                    <td class="text-center">0-1</td>
                    <td>
                        <select name="aplicacion_metodologia" class="form-select puntaje" <?php echo $disabledAttr; ?> data-max="1">
                            <option value="">Seleccione</option>
                            <option value="1" <?php echo isSelected('aplicacion_metodologia', '1', $attendeeData) ?>>SI</option>
                            <option value="0" <?php echo isSelected('aplicacion_metodologia', '0', $attendeeData) ?>>NO</option>
                        </select>
                    </td>
                </tr>

                <!-- 4. Descripción metodología materialidad -->
                <tr>
                    <td>
                        <strong>Describe la metodología seguida para determinar la materialidad</strong>
                        <p class="small text-muted">0: no | 1: descripción básica | 2: describe la metodología | 3: descripción ampliamente detallada</p>
                    </td>
                    <td class="text-center">0-3</td>
                    <td>
                        <select name="descripcion_metodologia" class="form-select puntaje" <?php echo $disabledAttr; ?> data-max="3">
                            <option value="">Seleccione</option>
                            <option value="0" <?php echo isSelected('descripcion_metodologia', '0', $attendeeData) ?>>0</option>
                            <option value="1" <?php echo isSelected('descripcion_metodologia', '1', $attendeeData) ?>>1</option>
                            <option value="2" <?php echo isSelected('descripcion_metodologia', '2', $attendeeData) ?>>2</option>
                            <option value="3" <?php echo isSelected('descripcion_metodologia', '3', $attendeeData) ?>>3</option>
                        </select>
                    </td>
                </tr>

                <!-- 5. Declaración de valores -->
                <tr>
                    <td>
                        <strong>Describe la declaración de valores de la empresa</strong>
                        <p class="small text-muted">0: no | 1: descripción básica | 2: la declaración existe | 3: declaración ampliamente detallada</p>
                    </td>
                    <td class="text-center">0-3</td>
                    <td>
                        <select name="descripcion_valores" class="form-select puntaje" <?php echo $disabledAttr; ?> data-max="3">
                            <option value="">Seleccione</option>
                            <option value="0" <?php echo isSelected('descripcion_valores', '0', $attendeeData) ?>>0</option>
                            <option value="1" <?php echo isSelected('descripcion_valores', '1', $attendeeData) ?>>1</option>
                            <option value="2" <?php echo isSelected('descripcion_valores', '2', $attendeeData) ?>>2</option>
                            <option value="3" <?php echo isSelected('descripcion_valores', '3', $attendeeData) ?>>3</option>
                        </select>
                    </td>
                </tr>

                <!-- 6. Compromisos Dirección -->
                <tr>
                    <td>
                        <strong>Compromisos asumidos por la Dirección</strong> con relación a la gestión sostenible
                        <p class="small text-muted">0: no hay compromisos | 1: enunciados algunos | 2: compromisos con suficiente detalle</p>
                    </td>
                    <td class="text-center">0-2</td>
                    <td>
                        <select name="compromisos_direccion" class="form-select puntaje" <?php echo $disabledAttr; ?> data-max="2">
                            <option value="">Seleccione</option>
                            <option value="0" <?php echo isSelected('compromisos_direccion', '0', $attendeeData) ?>>0</option>
                            <option value="1" <?php echo isSelected('compromisos_direccion', '1', $attendeeData) ?>>1</option>
                            <option value="2" <?php echo isSelected('compromisos_direccion', '2', $attendeeData) ?>>2</option>
                        </select>
                    </td>
                </tr>

                <!-- 7. Política de Sostenibilidad -->
                <tr>
                    <td>
                        <strong>Existencia de política de Sostenibilidad</strong>
                        <p class="small text-muted">0: no | 1: política enunciada | 2: política corporativa aplicada | 3: responde a realidad local</p>
                    </td>
                    <td class="text-center">0-3</td>
                    <td>
                        <select name="politica_sostenibilidad" class="form-select puntaje" <?php echo $disabledAttr; ?> data-max="3">
                            <option value="">Seleccione</option>
                            <option value="0" <?php echo isSelected('politica_sostenibilidad', '0', $attendeeData) ?>>0</option>
                            <option value="1" <?php echo isSelected('politica_sostenibilidad', '1', $attendeeData) ?>>1</option>
                            <option value="2" <?php echo isSelected('politica_sostenibilidad', '2', $attendeeData) ?>>2</option>
                            <option value="3" <?php echo isSelected('politica_sostenibilidad', '3', $attendeeData) ?>>3</option>
                        </select>
                    </td>
                </tr>

                <!-- 8. Identificación grupos de interés -->
                <tr>
                    <td>
                        <strong>Describe metodología para identificación de grupos de interés</strong>
                        <p class="small text-muted">0: no | 1: descripción básica | 2: describe la metodología | 3: descripción ampliamente detallada</p>
                    </td>
                    <td class="text-center">0-3</td>
                    <td>
                        <select name="identificacion_grupos_interes" class="form-select puntaje" <?php echo $disabledAttr; ?> data-max="3">
                            <option value="">Seleccione</option>
                            <option value="0" <?php echo isSelected('identificacion_grupos_interes', '0', $attendeeData) ?>>0</option>
                            <option value="1" <?php echo isSelected('identificacion_grupos_interes', '1', $attendeeData) ?>>1</option>
                            <option value="2" <?php echo isSelected('identificacion_grupos_interes', '2', $attendeeData) ?>>2</option>
                            <option value="3" <?php echo isSelected('identificacion_grupos_interes', '3', $attendeeData) ?>>3</option>
                        </select>
                    </td>
                </tr>

                <!-- 9. Procesos de diálogo -->
                <tr>
                    <td>
                        <strong>Describe procesos de diálogo con grupos de interés</strong>
                        <p class="small text-muted">0: no hay alusión | 1: se mencionan diálogos | 2: describe enfoque metodológico detallado</p>
                    </td>
                    <td class="text-center">0-2</td>
                    <td>
                        <select name="procesos_dialogo" class="form-select puntaje" <?php echo $disabledAttr; ?> data-max="2">
                            <option value="">Seleccione</option>
                            <option value="0" <?php echo isSelected('procesos_dialogo', '0', $attendeeData) ?>>0</option>
                            <option value="1" <?php echo isSelected('procesos_dialogo', '1', $attendeeData) ?>>1</option>
                            <option value="2" <?php echo isSelected('procesos_dialogo', '2', $attendeeData) ?>>2</option>
                        </select>
                    </td>
                </tr>

                <!-- 10. ODS -->
                <tr>
                    <td>
                        <strong>Alineado con los Objetivos de Desarrollo Sostenible</strong> de Naciones Unidas
                        <p class="small text-muted">0: No los menciona | 1: Menciona integración | 2: Identifica acciones | 3: Presenta datos cuantitativos precisos</p>
                    </td>
                    <td class="text-center">0-3</td>
                    <td>
                        <select name="alineado_ods" class="form-select puntaje" <?php echo $disabledAttr; ?> data-max="3">
                            <option value="">Seleccione</option>
                            <option value="0" <?php echo isSelected('alineado_ods', '0', $attendeeData) ?>>0</option>
                            <option value="1" <?php echo isSelected('alineado_ods', '1', $attendeeData) ?>>1</option>
                            <option value="2" <?php echo isSelected('alineado_ods', '2', $attendeeData) ?>>2</option>
                            <option value="3" <?php echo isSelected('alineado_ods', '3', $attendeeData) ?>>3</option>
                        </select>
                    </td>
                </tr>

                <!-- Sección Desempeño -->
                <tr class="table-secondary">
                    <td colspan="3"><strong>Sobre el reporte de desempeño:</strong></td>
                </tr>

                <!-- 11. Desempeño Económico -->
                <tr>
                    <td>Incluye información del desempeño en la dimensión <strong>económica</strong></td>
                    <td class="text-center">0-3</td>
                    <td>
                        <select name="desempeno_economico" class="form-select puntaje" <?php echo $disabledAttr; ?> data-max="3">
                            <option value="">Seleccione</option>
                            <option value="0" <?php echo isSelected('desempeno_economico', '0', $attendeeData) ?>>0</option>
                            <option value="1" <?php echo isSelected('desempeno_economico', '1', $attendeeData) ?>>1</option>
                            <option value="2" <?php echo isSelected('desempeno_economico', '2', $attendeeData) ?>>2</option>
                            <option value="3" <?php echo isSelected('desempeno_economico', '3', $attendeeData) ?>>3</option>
                        </select>
                    </td>
                </tr>

                <!-- 12. Desempeño Ambiental -->
                <tr>
                    <td>Incluye información del desempeño en la dimensión <strong>ambiental</strong></td>
                    <td class="text-center">0-3</td>
                    <td>
                        <select name="desempeno_ambiental" class="form-select puntaje" <?php echo $disabledAttr; ?> data-max="3">
                            <option value="">Seleccione</option>
                            <option value="0" <?php echo isSelected('desempeno_ambiental', '0', $attendeeData) ?>>0</option>
                            <option value="1" <?php echo isSelected('desempeno_ambiental', '1', $attendeeData) ?>>1</option>
                            <option value="2" <?php echo isSelected('desempeno_ambiental', '2', $attendeeData) ?>>2</option>
                            <option value="3" <?php echo isSelected('desempeno_ambiental', '3', $attendeeData) ?>>3</option>
                        </select>
                    </td>
                </tr>

                <!-- 13. Desempeño Social -->
                <tr>
                    <td>Incluye información del desempeño en la dimensión <strong>social</strong></td>
                    <td class="text-center">0-3</td>
                    <td>
                        <select name="desempeno_social" class="form-select puntaje" <?php echo $disabledAttr; ?> data-max="3">
                            <option value="">Seleccione</option>
                            <option value="0" <?php echo isSelected('desempeno_social', '0', $attendeeData) ?>>0</option>
                            <option value="1" <?php echo isSelected('desempeno_social', '1', $attendeeData) ?>>1</option>
                            <option value="2" <?php echo isSelected('desempeno_social', '2', $attendeeData) ?>>2</option>
                            <option value="3" <?php echo isSelected('desempeno_social', '3', $attendeeData) ?>>3</option>
                        </select>
                    </td>
                </tr>

                <!-- Referencia -->
                <tr>
                    <td colspan="3" class="small text-muted">
                        0: no hay información | 1: información básica cualitativa | 2: información cuali y cuantitativa | 3: amplio detalle con varios indicadores
                    </td>
                </tr>

                <!-- 14. Sistema de Gobernanza -->
                <tr>
                    <td>
                        <strong>Sistema de gobernanza</strong> incluyendo acciones de transparencia y comportamiento ético
                        <p class="small text-muted">0: no | 1: descripción básica | 2: describe sistema | 3: amplio grado de detalle</p>
                    </td>
                    <td class="text-center">0-3</td>
                    <td>
                        <select name="sistema_gobernanza" class="form-select puntaje" <?php echo $disabledAttr; ?> data-max="3">
                            <option value="">Seleccione</option>
                            <option value="0" <?php echo isSelected('sistema_gobernanza', '0', $attendeeData) ?>>0</option>
                            <option value="1" <?php echo isSelected('sistema_gobernanza', '1', $attendeeData) ?>>1</option>
                            <option value="2" <?php echo isSelected('sistema_gobernanza', '2', $attendeeData) ?>>2</option>
                            <option value="3" <?php echo isSelected('sistema_gobernanza', '3', $attendeeData) ?>>3</option>
                        </select>
                    </td>
                </tr>

                <!-- 15. Relación variables económicas -->
                <tr>
                    <td>
                        Indica la <strong>relación entre variables económicas</strong> y dimensiones social/ambiental
                        <p class="small text-muted">0: no se indica | 1: indica parcialmente | 2: expone claramente</p>
                    </td>
                    <td class="text-center">0-2</td>
                    <td>
                        <select name="relacion_variables_economicas" class="form-select puntaje" <?php echo $disabledAttr; ?> data-max="2">
                            <option value="">Seleccione</option>
                            <option value="0" <?php echo isSelected('relacion_variables_economicas', '0', $attendeeData) ?>>0</option>
                            <option value="1" <?php echo isSelected('relacion_variables_economicas', '1', $attendeeData) ?>>1</option>
                            <option value="2" <?php echo isSelected('relacion_variables_economicas', '2', $attendeeData) ?>>2</option>
                        </select>
                    </td>
                </tr>

                <!-- Sección Factores de Calidad -->
                <tr class="table-secondary">
                    <td colspan="3"><strong>En cuanto a los factores de calidad considerados por GRI (G4):</strong></td>
                </tr>

                <!-- 16. Equilibrio -->
                <tr>
                    <td>Equilibrio de la información expuesta</td>
                    <td class="text-center">0-2</td>
                    <td>
                        <select name="factor_equilibrio" class="form-select puntaje" <?php echo $disabledAttr; ?> data-max="2">
                            <option value="">Seleccione</option>
                            <option value="0" <?php echo isSelected('factor_equilibrio', '0', $attendeeData) ?>>0</option>
                            <option value="1" <?php echo isSelected('factor_equilibrio', '1', $attendeeData) ?>>1</option>
                            <option value="2" <?php echo isSelected('factor_equilibrio', '2', $attendeeData) ?>>2</option>
                        </select>
                    </td>
                </tr>

                <!-- 17. Comparabilidad -->
                <tr>
                    <td>Comparabilidad</td>
                    <td class="text-center">0-2</td>
                    <td>
                        <select name="factor_comparabilidad" class="form-select puntaje" <?php echo $disabledAttr; ?> data-max="2">
                            <option value="">Seleccione</option>
                            <option value="0" <?php echo isSelected('factor_comparabilidad', '0', $attendeeData) ?>>0</option>
                            <option value="1" <?php echo isSelected('factor_comparabilidad', '1', $attendeeData) ?>>1</option>
                            <option value="2" <?php echo isSelected('factor_comparabilidad', '2', $attendeeData) ?>>2</option>
                        </select>
                    </td>
                </tr>

                <!-- 18. Precisión -->
                <tr>
                    <td>Precisión de la información</td>
                    <td class="text-center">0-2</td>
                    <td>
                        <select name="factor_precision" class="form-select puntaje" <?php echo $disabledAttr; ?> data-max="2">
                            <option value="">Seleccione</option>
                            <option value="0" <?php echo isSelected('factor_precision', '0', $attendeeData) ?>>0</option>
                            <option value="1" <?php echo isSelected('factor_precision', '1', $attendeeData) ?>>1</option>
                            <option value="2" <?php echo isSelected('factor_precision', '2', $attendeeData) ?>>2</option>
                        </select>
                    </td>
                </tr>

                <!-- 19. Periodicidad -->
                <tr>
                    <td>Periodicidad</td>
                    <td class="text-center">0-2</td>
                    <td>
                        <select name="factor_periodicidad" class="form-select puntaje" <?php echo $disabledAttr; ?> data-max="2">
                            <option value="">Seleccione</option>
                            <option value="0" <?php echo isSelected('factor_periodicidad', '0', $attendeeData) ?>>0</option>
                            <option value="1" <?php echo isSelected('factor_periodicidad', '1', $attendeeData) ?>>1</option>
                            <option value="2" <?php echo isSelected('factor_periodicidad', '2', $attendeeData) ?>>2</option>
                        </select>
                    </td>
                </tr>

                <!-- 20. Claridad -->
                <tr>
                    <td>Claridad</td>
                    <td class="text-center">0-2</td>
                    <td>
                        <select name="factor_claridad" class="form-select puntaje" <?php echo $disabledAttr; ?> data-max="2">
                            <option value="">Seleccione</option>
                            <option value="0" <?php echo isSelected('factor_claridad', '0', $attendeeData) ?>>0</option>
                            <option value="1" <?php echo isSelected('factor_claridad', '1', $attendeeData) ?>>1</option>
                            <option value="2" <?php echo isSelected('factor_claridad', '2', $attendeeData) ?>>2</option>
                        </select>
                    </td>
                </tr>

                <!-- 21. Verificación -->
                <tr>
                    <td>Existencia de Verificación Externa</td>
                    <td class="text-center">0-2</td>
                    <td>
                        <select name="factor_verificacion" class="form-select puntaje" <?php echo $disabledAttr; ?> data-max="2">
                            <option value="">Seleccione</option>
                            <option value="0" <?php echo isSelected('factor_verificacion', '0', $attendeeData) ?>>0</option>
                            <option value="1" <?php echo isSelected('factor_verificacion', '1', $attendeeData) ?>>1</option>
                            <option value="2" <?php echo isSelected('factor_verificacion', '2', $attendeeData) ?>>2</option>
                        </select>
                    </td>
                </tr>

                <!-- Referencia factores -->
                <tr>
                    <td colspan="3" class="small text-muted">
                        0: no se percibe | 1: el factor está presente | 2: excede ampliamente la calidad
                    </td>
                </tr>

                <!-- Puntaje Total -->
                <tr class="table-dark">
                    <td><strong>PUNTAJE MÁXIMO: 48</strong></td>
                    <td></td>
                    <td>
                        <input type="text" name="puntaje_total" id="puntajeTotal" class="form-control" readonly value="<?php echo htmlspecialchars($attendeeData['puntaje_total'] ?? '0') ?>">
                    </td>
                </tr>
            </tbody>
        </table>

        <!-- Comentarios -->
        <div class="mb-3">
            <label><strong>Comentarios</strong> (utilizar como excepción):</label>
            <textarea name="comentarios" class="form-control" rows="3" <?php echo $disabledAttr; ?>><?php echo htmlspecialchars($attendeeData['comentarios'] ?? '') ?></textarea>
        </div>

        <!-- Aceptación -->
        <div class="form-check mb-4">
            <input type="checkbox" name="aceptacion_reglamento" class="form-check-input" id="aceptacionReglamento" required <?php echo (isset($attendeeData['cerrado']) && $attendeeData['cerrado'] == 1) || ! empty($attendeeData['id']) ? 'checked ' : ''; ?><?php echo $disabledAttr; ?>>
            <label for="aceptacionReglamento" class="form-check-label">
                Manifiesto estar conforme con el Reglamento de Jurado y no poseer vínculos directos con la organización o personas concursantes, o competidores, que me impidan ser objetivo en la emisión de mi voto.
            </label>
        </div>

        <!-- Input hidden para parcial -->
        <input type="hidden" name="parcial" id="guardaParcial" value="0">

        <!-- Botones -->
        <div class="mb-3">
            <?php if (puedeEditar() && ! $estaCerrado): ?>
                <a href="<?php echo BASE_URL ?>" class="btn btn-primary">Salir</a>
                <button type="submit" class="btn btn-success">Enviar</button>
                <button type="submit" class="btn btn-secondary" onclick="guardarParcial()">Guardar y continuar más tarde</button>
            <?php else: ?>
                <a href="<?php echo BASE_URL ?>" class="btn btn-primary">Salir</a>
            <?php endif; ?>
        </div>
    </form>

    <!-- Mensaje de confirmación -->
    <?php if ($mensajeExito): ?>
        <?php
        $titulo = $mensajeExito === 'enviado' ? '¡Evaluación cerrada!' : 'Borrador guardado';
        $icono  = $mensajeExito === 'enviado' ? 'success' : 'info';
        showMessage($titulo, $icono);
        ?>
    <?php endif; ?>
</div>

<script>
    // Calcular puntaje total
    function calcularTotal() {
        const selects = document.querySelectorAll('.puntaje');
        let total = 0;

        selects.forEach(select => {
            const value = parseInt(select.value) || 0;
            total += value;
        });

        document.getElementById('puntajeTotal').value = total;
    }

    // Agregar event listeners
    document.querySelectorAll('.puntaje').forEach(select => {
        select.addEventListener('change', calcularTotal);
    });

    // Calcular total al cargar (por si hay datos precargados)
    calcularTotal();

    // Guardar parcial
    function guardarParcial() {
        document.getElementById('guardaParcial').value = "1";
        document.getElementById('formSostenibilidad').requestSubmit();
    }
</script>