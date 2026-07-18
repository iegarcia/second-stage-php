<?php
require_once __DIR__ . '/../../controllers/IntegradoController.php';
require_once __DIR__ . '/../../helpers/functions.php';

// Verificar que $id esté definido
if (! isset($id) || $id === null) {
    // Extraer ID de la URL si no está definido
    $uri = $_SERVER['REQUEST_URI'] ?? '';
    if (preg_match('#integrado/(\d+)#', $uri, $matches)) {
        $id = (int) $matches[1];
    }
}

// Obtener datos del postulante + datos guardados (delegado al controller)
$attendeeData = getIntegradoData($id ?? null);

// Verificar si ya está cerrado (no se puede modificar)
$estaCerrado = isset($attendeeData['cerrado']) && $attendeeData['cerrado'] == 1;
$disabledAttr = (puedeEditar() && ! $estaCerrado) ? '' : 'disabled';

// Variable para mensaje de confirmación
$mensajeExito = null;

// Procesar POST solo si no está cerrado
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$estaCerrado) {
    // Preparar datos para guardar
    if (isset($_POST["parcial"])) {
        $_POST["cerrado"] = 0;
    } else {
        $_POST["cerrado"] = 1;
    }
    $_POST["juez"]                         = $_SESSION["user"]["name"];
    $_POST["persona_empresa_organizacion"] = $attendeeData["persona_empresa_organizacion"];
    $_POST["nombre_anio_reporte"]          = $attendeeData["nombre_anio_reporte"];
    $_POST["categoria"]                    = "Reporte Integrado";

    // Guardar en BD (delegado al controller)
    $resultado = procesarIntegrado($_POST);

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
        <h6 class="form-header-title"><strong>Planilla de Evaluación - REPORTE INTEGRADO</strong></h6>
    </div>

    <table class="table table-bordered">
        <tbody>
            <tr>
                <td><label>Nombre Empresa / Organización:</label></td>
                <td><?php echo htmlspecialchars($attendeeData["persona_empresa_organizacion"] ?? "") ?></td>
            </tr>
            <tr>
                <td><label>Nombre - Año del Reporte:</label></td>
                <td><?php echo htmlspecialchars($attendeeData["nombre_anio_reporte"] ?? "Cargando...") ?></td>
            </tr>
        </tbody>
    </table>

    <!-- Mensajes informativos -->
    <?php mostrarEstado($estaCerrado, $attendeeData); ?>

    <form action="" method="post" id="formIntegrado">
        <table class="table table-bordered align-middle">
            <thead class="table-dark">
                <tr>
                    <th>CRITERIOS DE EVALUACIÓN</th>
                    <th class="text-center" style="width: 120px;">Intervalo</th>
                    <th class="text-center" style="width: 100px;">Puntaje</th>
                </tr>
            </thead>
            <tbody>
                <!-- 1. Descripción general -->
                <tr>
                    <td>
                        <strong>Descripción general</strong> de la organización y de su entorno externo
                        <p class="small text-muted">
                            0: no | 1: descripción básica | 2: la declaración existe | 3: declaración ampliamente detallada.
                            <br><strong>Guía:</strong> identifica misión, visión, valores éticos, principales actividades y mercados (interno). Factores legales, comerciales, políticos, ambientales (externo)
                        </p>
                    </td>
                    <td class="text-center">0-3</td>
                    <td>
                        <select name="descripcion_general" class="form-select puntaje" <?php echo $disabledAttr; ?> data-max="3">
                            <option value="">Seleccione</option>
                            <option value="0" <?php echo isSelected('descripcion_general', '0', $attendeeData); ?>>0</option>
                            <option value="1" <?php echo isSelected('descripcion_general', '1', $attendeeData); ?>>1</option>
                            <option value="2" <?php echo isSelected('descripcion_general', '2', $attendeeData); ?>>2</option>
                            <option value="3" <?php echo isSelected('descripcion_general', '3', $attendeeData); ?>>3</option>
                        </select>
                    </td>
                </tr>

                <!-- 2. Gobierno Corporativo -->
                <tr>
                    <td>
                        <strong>Gobierno Corporativo</strong>
                        <p class="small text-muted">
                            0: no | 1: descripción básica | 2: la declaración existe | 3: declaración ampliamente detallada
                            <br><strong>Guía:</strong> estructura de gobierno y liderazgo, proceso para toma de decisiones, modelos de compensaciones, acciones de órganos de gobierno para monitorear gestión estratégica.
                        </p>
                    </td>
                    <td class="text-center">0-3</td>
                    <td>
                        <select name="gobierno_corporativo" class="form-select puntaje" <?php echo $disabledAttr; ?> data-max="3">
                            <option value="">Seleccione</option>
                            <option value="0" <?php echo isSelected('gobierno_corporativo', '0', $attendeeData); ?>>0</option>
                            <option value="1" <?php echo isSelected('gobierno_corporativo', '1', $attendeeData); ?>>1</option>
                            <option value="2" <?php echo isSelected('gobierno_corporativo', '2', $attendeeData); ?>>2</option>
                            <option value="3" <?php echo isSelected('gobierno_corporativo', '3', $attendeeData); ?>>3</option>
                        </select>
                    </td>
                </tr>

                <!-- 3. Modelo de Negocio -->
                <tr>
                    <td>
                        <strong>Modelo de Negocio</strong>
                        <p class="small text-muted">
                            0: no | 1: descripción básica | 2: la declaración existe | 3: declaración ampliamente detallada
                            <br><strong>Guía:</strong> descripción de actividades, principales negocios, resultados obtenidos, identificación de grupos de interés relevantes, identificación de resultados positivos y negativos de la gestión.
                        </p>
                    </td>
                    <td class="text-center">0-3</td>
                    <td>
                        <select name="modelo_negocio" class="form-select puntaje" <?php echo $disabledAttr; ?> data-max="3">
                            <option value="">Seleccione</option>
                            <option value="0" <?php echo isSelected('modelo_negocio', '0', $attendeeData); ?>>0</option>
                            <option value="1" <?php echo isSelected('modelo_negocio', '1', $attendeeData); ?>>1</option>
                            <option value="2" <?php echo isSelected('modelo_negocio', '2', $attendeeData); ?>>2</option>
                            <option value="3" <?php echo isSelected('modelo_negocio', '3', $attendeeData); ?>>3</option>
                        </select>
                    </td>
                </tr>

                <!-- 4. Riesgos y oportunidades -->
                <tr>
                    <td>
                        <strong>Riesgos y oportunidades</strong>
                        <p class="small text-muted">
                            0: no | 1: descripción básica | 2: la declaración existe | 3: declaración ampliamente detallada
                            <br><strong>Guía:</strong> identifica principales riesgos internos y externos, y enuncia principales medidas adoptadas para mitigar los riesgos más relevantes.
                        </p>
                    </td>
                    <td class="text-center">0-3</td>
                    <td>
                        <select name="riesgos_oportunidades" class="form-select puntaje" <?php echo $disabledAttr; ?> data-max="3">
                            <option value="">Seleccione</option>
                            <option value="0" <?php echo isSelected('riesgos_oportunidades', '0', $attendeeData); ?>>0</option>
                            <option value="1" <?php echo isSelected('riesgos_oportunidades', '1', $attendeeData); ?>>1</option>
                            <option value="2" <?php echo isSelected('riesgos_oportunidades', '2', $attendeeData); ?>>2</option>
                            <option value="3" <?php echo isSelected('riesgos_oportunidades', '3', $attendeeData); ?>>3</option>
                        </select>
                    </td>
                </tr>

                <!-- 5. Estrategia y recursos -->
                <tr>
                    <td>
                        <strong>Estrategia y asignación de recursos</strong>
                        <p class="small text-muted">
                            0: no | 1: descripción básica | 2: la declaración existe | 3: declaración ampliamente detallada
                            <br><strong>Guía:</strong> identifica objetivos estratégicos de corto, mediano y largo plazo, y asignación de recursos para el logro de esos objetivos.
                        </p>
                    </td>
                    <td class="text-center">0-3</td>
                    <td>
                        <select name="estrategia_recursos" class="form-select puntaje" <?php echo $disabledAttr; ?> data-max="3">
                            <option value="">Seleccione</option>
                            <option value="0" <?php echo isSelected('estrategia_recursos', '0', $attendeeData); ?>>0</option>
                            <option value="1" <?php echo isSelected('estrategia_recursos', '1', $attendeeData); ?>>1</option>
                            <option value="2" <?php echo isSelected('estrategia_recursos', '2', $attendeeData); ?>>2</option>
                            <option value="3" <?php echo isSelected('estrategia_recursos', '3', $attendeeData); ?>>3</option>
                        </select>
                    </td>
                </tr>

                <!-- 6. Desempeño -->
                <tr>
                    <td>
                        <strong>Desempeño</strong>
                        <p class="small text-muted">
                            0: no | 1: descripción básica | 2: la declaración existe | 3: declaración ampliamente detallada
                            <br><strong>Guía:</strong> expone información cuali y cuantitativa del desempeño financiero y medido en términos ambientales o sociales. Vínculo evolutivo respecto del último reporte y estado de relación con grupos de interés.
                        </p>
                    </td>
                    <td class="text-center">0-3</td>
                    <td>
                        <select name="desempeno" class="form-select puntaje" <?php echo $disabledAttr; ?> data-max="3">
                            <option value="">Seleccione</option>
                            <option value="0" <?php echo isSelected('desempeno', '0', $attendeeData); ?>>0</option>
                            <option value="1" <?php echo isSelected('desempeno', '1', $attendeeData); ?>>1</option>
                            <option value="2" <?php echo isSelected('desempeno', '2', $attendeeData); ?>>2</option>
                            <option value="3" <?php echo isSelected('desempeno', '3', $attendeeData); ?>>3</option>
                        </select>
                    </td>
                </tr>

                <!-- 7. Perspectivas futuras -->
                <tr>
                    <td>
                        <strong>Perspectivas futuras</strong>
                        <p class="small text-muted">
                            0: no | 1: descripción básica | 2: la declaración existe | 3: declaración ampliamente detallada
                            <br><strong>Guía:</strong> identifica desafíos y metas para el próximo período, enfoques o procedimientos nuevos, intenciones respecto del diálogo con grupos de interés.
                        </p>
                    </td>
                    <td class="text-center">0-3</td>
                    <td>
                        <select name="perspectivas_futuras" class="form-select puntaje" <?php echo $disabledAttr; ?> data-max="3">
                            <option value="">Seleccione</option>
                            <option value="0" <?php echo isSelected('perspectivas_futuras', '0', $attendeeData); ?>>0</option>
                            <option value="1" <?php echo isSelected('perspectivas_futuras', '1', $attendeeData); ?>>1</option>
                            <option value="2" <?php echo isSelected('perspectivas_futuras', '2', $attendeeData); ?>>2</option>
                            <option value="3" <?php echo isSelected('perspectivas_futuras', '3', $attendeeData); ?>>3</option>
                        </select>
                    </td>
                </tr>

                <!-- 8. Bases de elaboración -->
                <tr>
                    <td>
                        <strong>Bases de elaboración y presentación</strong>
                        <p class="small text-muted">
                            0: no | 1: descripción básica | 2: la declaración existe | 3: declaración ampliamente detallada
                            <br><strong>Guía:</strong> identifica qué guía se utilizó, qué partes cubre, grado de aplicación, alcance, fecha y período cubierto, periodicidad, tipo de información, formato, responsable de elaboración.
                        </p>
                    </td>
                    <td class="text-center">0-3</td>
                    <td>
                        <select name="bases_elaboracion" class="form-select puntaje" <?php echo $disabledAttr; ?> data-max="3">
                            <option value="">Seleccione</option>
                            <option value="0" <?php echo isSelected('bases_elaboracion', '0', $attendeeData); ?>>0</option>
                            <option value="1" <?php echo isSelected('bases_elaboracion', '1', $attendeeData); ?>>1</option>
                            <option value="2" <?php echo isSelected('bases_elaboracion', '2', $attendeeData); ?>>2</option>
                            <option value="3" <?php echo isSelected('bases_elaboracion', '3', $attendeeData); ?>>3</option>
                        </select>
                    </td>
                </tr>

                <!-- Puntaje Total -->
                <tr class="table-dark">
                    <td><strong>PUNTAJE MÁXIMO: 24</strong></td>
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
            <textarea name="comentarios" class="form-control" rows="3" <?php echo $disabledAttr; ?>></textarea>
        </div>

        <!-- Aceptación -->
        <div class="form-check mb-4">
            <input type="checkbox" name="aceptacion_reglamento" class="form-check-input" id="aceptacionReglamento" required <?php echo ((isset($attendeeData['cerrado']) && $attendeeData['cerrado'] == 1) || !empty($attendeeData['id'])) ? 'checked ' : ''; ?><?php echo $disabledAttr; ?>>
            <label for="aceptacionReglamento" class="form-check-label">
                Manifiesto estar conforme con el Reglamento de Jurado y no poseer vínculos directos con la organización o personas concursantes, o competidores, que me impidan ser objetivo en la emisión de mi voto.
            </label>
        </div>

        <!-- Guardar parcial (hidden) -->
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

    // Calcular total al cargar la página con los valores ya precargados
    calcularTotal();

    // Guardar parcial
    function guardarParcial() {
        document.getElementById('guardaParcial').value = "1";
        document.getElementById('formSostenibilidad').requestSubmit();
    }
</script>