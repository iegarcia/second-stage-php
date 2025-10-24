<?php
// ReporteInnovacion.php
// Formulario para Innovación en Reporte de Sostenibilidad

include_once __DIR__ . '/../../components/AppNavbar.php';
include_once __DIR__ . '/../../components/CheckUser.php';
include_once __DIR__ . '/../../components/ProtectedRoutes.php';

// Procesamiento del formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $datos = [
        'personaEmpresaOrganizacion' => $_POST['personaEmpresaOrganizacion'] ?? '',
        'nombreAnioReporte' => $_POST['nombreAnioReporte'] ?? '',
        'categoria' => 'Innovación en Reporte de Sostenibilidad - Aplica a organizaciones que reporten desde hace más de 3 años',
        'juez' => $_POST['juez'] ?? '',
        'innovacionLograda' => $_POST['innovacionLograda'] ?? '',
        'tipoInnovacion' => $_POST['tipoInnovacion'] ?? '',
        'puntajeTotal' => $_POST['puntajeTotal'] ?? '',
        'comentarios' => $_POST['comentarios'] ?? '',
        'parcial' => isset($_POST['parcial']) ? true : false,
        'state' => isset($_POST['state']) ? $_POST['state'] : '',
    ];
    // Aquí guardarías los datos en la base de datos
    // ...
    $mensaje = 'Los datos se cargaron correctamente!';
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Innovación en Reporte de Sostenibilidad</title>
    <link rel="stylesheet" href="/assets/css/bootstrap.min.css">
</head>

<body>

    <div class="container mt-4">
        <h6 class="text-cian text-semibold">INNOVACIÓN EN REPORTE DE SOSTENIBILIDAD</h6>
        <p><em>Aplica a organizaciones que reporten desde hace más de 3 años</em></p>
        <?php if (isset($mensaje)) {
            echo "<div class='alert alert-success'>$mensaje</div>";
        } ?>
        <form method="POST">
            <div class="mb-3">
                <label for="personaEmpresaOrganizacion" class="form-label">Nombre Empresa / Organización</label>
                <input type="text" class="form-control" name="personaEmpresaOrganizacion" required>
            </div>
            <div class="mb-3">
                <label for="nombreAnioReporte" class="form-label">Nombre / Año reporte</label>
                <input type="text" class="form-control" name="nombreAnioReporte" required>
            </div>
            <div class="mb-3">
                <label for="juez" class="form-label">Juez/a</label>
                <input type="text" class="form-control" name="juez" required>
            </div>
            <div class="mb-3">
                <label for="innovacionLograda" class="form-label">Innovación lograda por la empresa en el armado del último reporte de sostenibilidad</label>
                <textarea class="form-control" name="innovacionLograda" required></textarea>
            </div>
            <div class="mb-3">
                <label for="tipoInnovacion" class="form-label">Tipo de Innovación</label>
                <select class="form-control" name="tipoInnovacion" required>
                    <option value="">Seleccione</option>
                    <option value="Narrativa">Narrativa</option>
                    <option value="Diálogo con grupos de interés">Diálogo con grupos de interés</option>
                    <option value="Alcance de la Comunicación">Alcance de la Comunicación</option>
                    <option value="Calidad de información">Calidad de información</option>
                    <option value="Adopción de nuevos estándares">Adopción de nuevos estándares</option>
                    <option value="Otra">Otra</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="puntajeTotal" class="form-label">Puntaje (de 1 a 10)</label>
                <input type="number" class="form-control" name="puntajeTotal" min="1" max="10" required>
            </div>
            <div class="mb-3">
                <label for="comentarios" class="form-label">Comentarios (opcional)</label>
                <textarea class="form-control" name="comentarios"></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Enviar</button>
            <button type="submit" name="parcial" value="1" class="btn btn-secondary">Guardar y continuar más tarde</button>
        </form>
    </div>
</body>

</html>