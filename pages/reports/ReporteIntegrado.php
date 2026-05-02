<?php
    require_once __DIR__ . '/../../controllers/IntegradoController.php';

    // Verificar que $id esté definido
    if (! isset($id) || $id === null) {
    // Extraer ID de la URL si no está definido
    $uri = $_SERVER['REQUEST_URI'] ?? '';
    if (preg_match('#integrado/(\d+)#', $uri, $matches)) {
        $id = (int) $matches[1];
    }
    }

    // Obtener datos del postulante (delegado al controller)
    $attendeeData = getIntegradoData($id ?? null);

    // Procesar POST
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Preparar datos para guardar
    if (isset($_POST["parcial"])) {
        $_POST["cerrado"] = 0;
    } else {
        $_POST["cerrado"] = 1;
    }
    $_POST["juez"]                         = $_SESSION["user"]["name"];
    $_POST["persona_empresa_organizacion"] = $attendeeData["persona_empresa_organizacion"];
    $_POST["nombre_anio_reporte"]          = $attendeeData["nombre_anio_reporte"];
    $_POST["categoria"]                    = "Reporte Integrado
";

    // Guardar en BD (delegado al controller)
    procesarIntegrado($_POST);

    // Redireccionar
    header("Location: " . BASE_URL);
    exit;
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
                        <select name="descripcion_general" class="form-select puntaje" data-max="3" required>
                            <option value="">Seleccione</option>
                            <option value="0">0</option>
                            <option value="1">1</option>
                            <option value="2">2</option>
                            <option value="3">3</option>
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
                        <select name="gobierno_corporativo" class="form-select puntaje" data-max="3" required>
                            <option value="">Seleccione</option>
                            <option value="0">0</option>
                            <option value="1">1</option>
                            <option value="2">2</option>
                            <option value="3">3</option>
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
                        <select name="modelo_negocio" class="form-select puntaje" data-max="3" required>
                            <option value="">Seleccione</option>
                            <option value="0">0</option>
                            <option value="1">1</option>
                            <option value="2">2</option>
                            <option value="3">3</option>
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
                        <select name="riesgos_oportunidades" class="form-select puntaje" data-max="3" required>
                            <option value="">Seleccione</option>
                            <option value="0">0</option>
                            <option value="1">1</option>
                            <option value="2">2</option>
                            <option value="3">3</option>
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
                        <select name="estrategia_recursos" class="form-select puntaje" data-max="3" required>
                            <option value="">Seleccione</option>
                            <option value="0">0</option>
                            <option value="1">1</option>
                            <option value="2">2</option>
                            <option value="3">3</option>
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
                        <select name="desempeno" class="form-select puntaje" data-max="3" required>
                            <option value="">Seleccione</option>
                            <option value="0">0</option>
                            <option value="1">1</option>
                            <option value="2">2</option>
                            <option value="3">3</option>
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
                        <select name="perspectivas_futuras" class="form-select puntaje" data-max="3" required>
                            <option value="">Seleccione</option>
                            <option value="0">0</option>
                            <option value="1">1</option>
                            <option value="2">2</option>
                            <option value="3">3</option>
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
                        <select name="bases_elaboracion" class="form-select puntaje" data-max="3" required>
                            <option value="">Seleccione</option>
                            <option value="0">0</option>
                            <option value="1">1</option>
                            <option value="2">2</option>
                            <option value="3">3</option>
                        </select>
                    </td>
                </tr>

                <!-- Puntaje Total -->
                <tr class="table-dark">
                    <td><strong>PUNTAJE MÁXIMO: 24</strong></td>
                    <td></td>
                    <td>
                        <input type="text" name="puntaje_total" id="puntajeTotal" class="form-control" readonly value="0">
                    </td>
                </tr>
            </tbody>
        </table>

        <!-- Comentarios -->
        <div class="mb-3">
            <label><strong>Comentarios</strong> (utilizar como excepción):</label>
            <textarea name="comentarios" class="form-control" rows="3"></textarea>
        </div>

        <!-- Aceptación -->
        <div class="form-check mb-4">
            <input type="checkbox" name="aceptacion_reglamento" class="form-check-input" id="aceptacionReglamento" required>
            <label for="aceptacionReglamento" class="form-check-label">
                Manifiesto estar conforme con el Reglamento de Jurado y no poseer vínculos directos con la organización o personas concursantes, o competidores, que me impidan ser objetivo en la emisión de mi voto.
            </label>
        </div>

        <!-- Guardar parcial (hidden) -->
        <input type="checkbox" name="parcial" hidden id="guardaParcial" value="1">

        <!-- Botones -->
        <div class="mb-3">
            <a href="<?php echo BASE_URL ?>" class="btn btn-primary">Salir</a>
            <button type="submit" class="btn btn-success">Enviar</button>
            <button type="button" class="btn btn-secondary" onclick="guardarParcial()">Guardar y continuar más tarde</button>
        </div>
    </form>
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

    // Guardar parcial
    function guardarParcial() {
        document.getElementById('guardaParcial').checked = true;
        document.getElementById('formIntegrado').submit();
    }
</script>
