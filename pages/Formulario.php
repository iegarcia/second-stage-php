<?php
require_once __DIR__ . '/../controllers/FormularioController.php';

$proposals = $_SESSION["second_forms"] ?? [];

$proposalDetails = array_filter($proposals, function ($a) use ($id) {
    return ($a->entry_id) == $id;
});

$attendeeData = getDetails(reset($proposalDetails)->fields);

// Obtener datos guardados si existen
$datosGuardados = getDatosGuardados(
    $attendeeData["people"],
    $attendeeData["initiative"],
    $_SESSION["user"]["name"]
);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (isset($_POST["parcial"])) {
        $_POST["cerrado"] = 0;
    } else {
        $_POST["cerrado"] = 1;
    }
    $_POST["juez"] = $_SESSION["user"]["name"];
    $_POST["persona_empresa_organizacion"] = $attendeeData["people"];
    $_POST["iniciativa"] = $attendeeData["initiative"];
    $_POST["categoria"] = $attendeeData["category"];
    procesarFormulario($_POST);
}

?>

<div class="form-container">

    <div class="logo-container">
        <img src="https://premiosostenibilidad.com.ar/wp-content/uploads/2025/05/INSCRIPCIONES-1536x384.webp" alt="Logo" width="100%">
    </div>

    <div class="form-header">
        <h6 class="form-header-title">
            PREMIO BRITCHAM ARGENTINA AL LIDERAZGO SOSTENIBLE 2023
        </h6>
        <h6 class="form-header-title">
            PLANILLA DE EVALUACIÓN - PRIMERA INSTANCIA
        </h6>
        <p>
            Categoría participación: <span class="text-yellow text-uppercase"><strong><?= $attendeeData["category"] ?></strong></span>
        </p>
    </div>
    <br>
    <form action="" method="post">
        <h6><strong>DATOS PARTICIPANTE</strong></h6>
        <br>
        <table class="table table-bordered">
            <tbody>
<tr>
<td><label>Persona / Empresa / Organización:</label></td>
<td><?= $attendeeData["people"] ?></td>
</tr>
<tr>
<td><label>Nombre Iniciativa:</label></td>
<td><?= $attendeeData["initiative"] ?></td>
</tr>
</tbody>
</table>

<?php if ($datosGuardados): ?>
<div class="alert alert-info mt-3">
    <strong>ℹ️ Hay datos guardados previamente.</strong> Los campos se han pre-llenado con la información guardada el <?= date('d/m/Y H:i', strtotime($datosGuardados['modificado_el'])) ?>
</div>
<?php endif; ?>
            </tbody>
        </table>

        <br>

        <table class="table table-bordered align-middle">
            <thead>
                <tr>
                    <th class="bg-darkGreen text-light">EVALUACIÓN - Puntaje máximo: 100</th>
                    <th class="bg-darkGreen text-light">Puntaje</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        <strong>Iniciativa General</strong> (máx. 25 puntos)
                        <p class="score-description">
                            Cruza horizontalmente las 3 dimensiones: ambiental, social y económica.<br><br>
                            Innovación | Escalabilidad | Replicabilidad | Contribución a los ODS y sus metas |
                            Herramientas de medición de impacto | Enfoque de largo plazo | Resultados 2021 a la fecha
                        </p>
                    </td>
                    <td><input type="number" name="puntaje_iniciativa_general" class="form-control light-emphasis" min="0" max="25" value="<?= $datosGuardados['puntaje_iniciativa_general'] ?? '' ?>"></td>
                </tr>

                <tr>
                    <td><strong>Dimensión Gestión Ambiental</strong> (máx. 25 puntos)</td>
<td><input type="number" name="puntaje_gestion_ambiental" class="form-control light-emphasis" min="0" max="25" value="<?= $datosGuardados['puntaje_gestion_ambiental'] ?? '' ?>"></td>
</tr>

<tr>
<td><strong>Dimensión Gestión Social</strong> (máx. 25 puntos)</td>
<td><input type="number" name="puntaje_gestion_social" class="form-control light-emphasis" min="0" max="25" value="<?= $datosGuardados['puntaje_gestion_social'] ?? '' ?>"></td>
</tr>

<tr>
<td><strong>Dimensión Gestión Económica</strong> (máx. 25 puntos)</td>
<td><input type="number" name="puntaje_gestion_economica" class="form-control light-emphasis" min="0" max="25" value="<?= $datosGuardados['puntaje_gestion_economica'] ?? '' ?>"></td>
                </tr>

                <tr>
<td><strong>PUNTAJE TOTAL:</strong></td>
<td><input type="text" name="puntaje_total" id="puntaje_total" class="form-control emphasis" readonly value="<?= $datosGuardados['puntaje_total'] ?? '' ?>"></td>
                </tr>
            </tbody>
        </table>

<div class="mb-3">
<label><strong>¿Considera que la Iniciativa merece ser premiada?</strong></label>
<textarea name="merece_premio" class="form-control light-emphasis" rows="3" placeholder="Responder SI o NO y justificar brevemente"><?= $datosGuardados['merece_premio'] ?? '' ?></textarea>
</div>

        <div class="form-header my-4">
            <p><strong>MENCIONES ESPECIALES</strong><br>De aplicar, utilizar escala 1 a 10 puntos por Mención</p>
        </div>

        <table class="table table-bordered">
            <tbody>
                <tr>
                    <td>
                        ¿La iniciativa merece una mención especial por su compromiso con la <strong>Diversidad e Inclusión</strong>?<br>
                        Responder SI-NO / Puntaje otorgado:
                    </td>
                </tr>
                <tr>
<td>
<textarea name="mencion_diversidad_justificacion" class="form-control emphasis mb-2" rows="3" placeholder="Breve justificación"><?= $datosGuardados['mencion_diversidad_justificacion'] ?? '' ?></textarea>
<input type="number" name="mencion_diversidad_puntaje" class="form-control emphasis" min="1" max="10" placeholder="Puntaje otorgado" value="<?= $datosGuardados['mencion_diversidad_puntaje'] ?? '' ?>">
</td>
                </tr>
            </tbody>
        </table>

        <table class="table table-bordered">
            <tbody>
                <tr>
                    <td>
                        ¿La iniciativa merece una mención especial por promover o generar acciones frente al <strong>Cambio Climático</strong>?<br>
                        Responder SI-NO / Puntaje otorgado:
                    </td>
                </tr>
                <tr>
<td>
<textarea name="mencion_clima_justificacion" class="form-control emphasis mb-2" rows="3" placeholder="Breve justificación"><?= $datosGuardados['mencion_clima_justificacion'] ?? '' ?></textarea>
<input type="number" name="mencion_clima_puntaje" class="form-control emphasis" min="1" max="10" placeholder="Puntaje otorgado" value="<?= $datosGuardados['mencion_clima_puntaje'] ?? '' ?>">
</td>
                </tr>
            </tbody>
        </table>

<div class="mb-3">
<label><strong>COMENTARIOS</strong> (opcional)</label>
<textarea name="comentarios" class="form-control text-dark" style="background-color:#b18fcc;" rows="3"><?= $datosGuardados['comentarios'] ?? '' ?></textarea>
</div>

        <div class="form-check mb-4 emphasis">
            <input type="checkbox" name="aceptacion_reglamento" class="form-check-input emphasis" id="aceptacionReglamento" required>
            <label for="aceptacionReglamento" class="form-check-label text-semibold">
                Manifiesto estar conforme con el Reglamento de Jurado y no poseer vínculos directos con la organización o personas concursantes, o competidores, que me impidan ser objetivo en la emisión de mi voto.
            </label>
        </div>

        <input type="hidden" name="parcial" id="guardaParcial" value="0">

        <div class="mb-3">
            <a href="<?php echo BASE_URL ?>" class="btn btn-primary">Salir</a>
            <button type="submit" class="btn btn-success">Enviar</button>
            <button type="button" class="btn btn-secondary" onclick="habilitarBorrador(event)">Guardar y continuar más tarde</button>
        </div>

<script>
// Suma automática de puntajes
const puntajeInputs = [
'puntaje_iniciativa_general',
'puntaje_gestion_ambiental',
'puntaje_gestion_social',
'puntaje_gestion_economica'
];
puntajeInputs.forEach(id => {
const input = document.getElementsByName(id)[0];
if (input) {
input.addEventListener('input', calcularTotal);
}
});

function calcularTotal() {
let total = 0;
puntajeInputs.forEach(id => {
const val = parseInt(document.getElementsByName(id)[0].value) || 0;
total += val;
});
document.getElementById('puntaje_total').value = total;
}

// Calcular total inicial si hay datos guardados
calcularTotal();

const habilitarBorrador = (e) => {
document.getElementById("guardaParcial").value = "1";
e.target.form.submit();
}
</script>

    </form>

</div>