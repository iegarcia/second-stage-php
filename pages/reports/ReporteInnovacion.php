<?php
    require_once __DIR__ . '/../../controllers/InnovacionController.php';

    // Obtener datos del postulante (delegado al controller)
    $attendeeData = getInnovacionData($id);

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
    $_POST["categoria"]                    = "Innovación en Reporte de Sostenibilidad - Aplica a organizaciones que reporten desde hace más de 3 años";
    $_POST["innovacion_lograda"]           = $attendeeData["innovacion_lograda"];

    // Guardar en BD (delegado al controller)
    procesarInnovacion($_POST);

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
        <h6 class="form-header-title text-cian"><strong>INNOVACIÓN EN REPORTE DE SOSTENIBILIDAD</strong></h6>
        <p><em>Aplica a organizaciones que reporten desde hace más de 3 años</em></p>
    </div>

    <form action="" method="post" id="formInnovacion">
        <h4 class="mt-4">DATOS PARTICIPANTE</h4>
        <table class="table table-bordered">
            <tbody>
                <tr>
                    <td><label style="font-size: 0.9em;">Nombre Empresa / Organización</label></td>
                    <td style="font-size: 0.9em;"><?php echo htmlspecialchars($attendeeData["persona_empresa_organizacion"] ?? "") ?></td>
                </tr>
                <tr>
                    <td><label style="font-size: 0.9em;">Nombre / Año reporte</label></td>
                    <td style="font-size: 0.9em;"><?php echo htmlspecialchars($attendeeData["nombre_anio_reporte"] ?? "Cargando...") ?></td>
                </tr>
            </tbody>
        </table>

        <h4 class="mt-5"><strong>CRITERIOS DE EVALUACIÓN</strong></h4>
        <br>

        <div class="mb-4">
            <label class="form-label">
                <strong>Innovación lograda por la empresa en el armado del último reporte de sostenibilidad:</strong>
            </label>
            <div class="alert alert-light border">
                <strong><?php echo htmlspecialchars($attendeeData["innovacion_lograda"] ?? "No hay datos") ?></strong>
            </div>
        </div>

        <div class="mb-4">
            <label class="form-label">
                <strong>Puntaje (Escala 1-10):</strong>
            </label>
            <input type="number" name="puntaje_innovacion" class="form-control" min="1" max="10" required placeholder="Ingrese puntaje del 1 al 10">
            <div class="form-text">Utilice escala del 1 al 10, donde 1 es el menor puntaje y 10 es el mayor.</div>
        </div>

        <!-- Comentarios -->
        <div class="mb-3">
            <label><strong>Comentarios</strong> (opcional):</label>
            <textarea name="comentarios" class="form-control" rows="3"></textarea>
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
    // Guardar parcial
    function guardarParcial() {
        document.getElementById('guardaParcial').checked = true;
        document.getElementById('formInnovacion').submit();
    }

    // Validación de puntaje
    document.querySelector('input[name="puntaje_innovacion"]').addEventListener('input', function(e) {
        const value = parseInt(e.target.value);
        if (value < 1 || value > 10) {
            e.target.setCustomValidity('El puntaje debe estar entre 1 y 10');
        } else {
            e.target.setCustomValidity('');
        }
    });
</script>
