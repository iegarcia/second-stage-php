<?php
// ReporteSostenibilidad.php
// Formulario para Reporte de Sostenibilidad

include_once __DIR__ . '/../../components/AppNavbar.php';
include_once __DIR__ . '/../../components/CheckUser.php';
include_once __DIR__ . '/../../components/ProtectedRoutes.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $datos = [
        'personaEmpresaOrganizacion' => $_POST['personaEmpresaOrganizacion'] ?? '',
        'nombreAnioReporte' => $_POST['nombreAnioReporte'] ?? '',
        'categoria' => 'Reporte de Sostenibilidad - Aplica a organizaciones que reporten hace 3 años máximo (o 4 años si el reporte fuese bienal)',
        'juez' => $_POST['juez'] ?? '',
        'puntajes' => [
            'cartaGerenciaGeneral' => $_POST['cartaGerenciaGeneral'] ?? '',
            'usoLineamientos' => $_POST['usoLineamientos'] ?? '',
            'aplicacionMetodologia' => $_POST['aplicacionMetodologia'] ?? '',
            'descripcionMetodologia' => $_POST['descripcionMetodologia'] ?? '',
            'descripcionValores' => $_POST['descripcionValores'] ?? '',
            'compromisosDireccion' => $_POST['compromisosDireccion'] ?? '',
            'existenciaPoliticaSostenibilidad' => $_POST['existenciaPoliticaSostenibilidad'] ?? '',
            'descripcionIdentificacionGruposInteres' => $_POST['descripcionIdentificacionGruposInteres'] ?? '',
            'descripcionProcesosDialogo' => $_POST['descripcionProcesosDialogo'] ?? '',
            'alineadoObjetivosDesarrolloSostenible' => $_POST['alineadoObjetivosDesarrolloSostenible'] ?? '',
            'desempenoEconomico' => $_POST['desempenoEconomico'] ?? '',
            'desempenoAmbiental' => $_POST['desempenoAmbiental'] ?? '',
            'desempenoSocial' => $_POST['desempenoSocial'] ?? '',
            'sistemaGobernanza' => $_POST['sistemaGobernanza'] ?? '',
            'relacionVariablesEconomicas' => $_POST['relacionVariablesEconomicas'] ?? '',
            'factoresEquilibrio' => $_POST['factoresEquilibrio'] ?? '',
            'factoresComparabilidad' => $_POST['factoresComparabilidad'] ?? '',
            'factoresPrecisión' => $_POST['factoresPrecisión'] ?? '',
            'factoresPeriodicidad' => $_POST['factoresPeriodicidad'] ?? '',
            'factoresClaridad' => $_POST['factoresClaridad'] ?? '',
            'factoresVerificación' => $_POST['factoresVerificación'] ?? '',
        ],
        'puntajeTotal' => $_POST['puntajeTotal'] ?? '',
        'comentarios' => $_POST['comentarios'] ?? '',
        'parcial' => isset($_POST['parcial']) ? true : false,
        'state' => isset($_POST['state']) ? $_POST['state'] : '',
        'aceptacionReglamento' => isset($_POST['aceptacionReglamento']) ? true : false,
    ];
    // Guardar datos en la base de datos
    // ...
    $mensaje = 'Los datos se cargaron correctamente!';
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Reporte de Sostenibilidad</title>
    <link rel="stylesheet" href="/assets/css/bootstrap.min.css">
</head>

<body>

    <div class="container mt-4">
        <h4 class="text-cian">Reporte de Sostenibilidad</h4>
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
            <table class="table">
                <thead>
                    <tr>
                        <th>CRITERIOS DE EVALUACIÓN</th>
                        <th>Puntaje</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Carta Gerencia General</td>
                        <td><input type="number" name="cartaGerenciaGeneral" class="form-control" min="0" max="10" required></td>
                    </tr>
                    <tr>
                        <td>Uso de Lineamientos</td>
                        <td><input type="number" name="usoLineamientos" class="form-control" min="0" max="10" required></td>
                    </tr>
                    <tr>
                        <td>Aplicación de Metodología</td>
                        <td><input type="number" name="aplicacionMetodologia" class="form-control" min="0" max="10" required></td>
                    </tr>
                    <tr>
                        <td>Descripción de Metodología</td>
                        <td><input type="number" name="descripcionMetodologia" class="form-control" min="0" max="10" required></td>
                    </tr>
                    <tr>
                        <td>Descripción de Valores</td>
                        <td><input type="number" name="descripcionValores" class="form-control" min="0" max="10" required></td>
                    </tr>
                    <tr>
                        <td>Compromisos de la Dirección</td>
                        <td><input type="number" name="compromisosDireccion" class="form-control" min="0" max="10" required></td>
                    </tr>
                    <tr>
                        <td>Existencia de Política de Sostenibilidad</td>
                        <td><input type="number" name="existenciaPoliticaSostenibilidad" class="form-control" min="0" max="10" required></td>
                    </tr>
                    <tr>
                        <td>Identificación de Grupos de Interés</td>
                        <td><input type="number" name="descripcionIdentificacionGruposInteres" class="form-control" min="0" max="10" required></td>
                    </tr>
                    <tr>
                        <td>Procesos de Diálogo</td>
                        <td><input type="number" name="descripcionProcesosDialogo" class="form-control" min="0" max="10" required></td>
                    </tr>
                    <tr>
                        <td>Alineado a Objetivos de Desarrollo Sostenible</td>
                        <td><input type="number" name="alineadoObjetivosDesarrolloSostenible" class="form-control" min="0" max="10" required></td>
                    </tr>
                    <tr>
                        <td>Desempeño Económico</td>
                        <td><input type="number" name="desempenoEconomico" class="form-control" min="0" max="10" required></td>
                    </tr>
                    <tr>
                        <td>Desempeño Ambiental</td>
                        <td><input type="number" name="desempenoAmbiental" class="form-control" min="0" max="10" required></td>
                    </tr>
                    <tr>
                        <td>Desempeño Social</td>
                        <td><input type="number" name="desempenoSocial" class="form-control" min="0" max="10" required></td>
                    </tr>
                    <tr>
                        <td>Sistema de Gobernanza</td>
                        <td><input type="number" name="sistemaGobernanza" class="form-control" min="0" max="10" required></td>
                    </tr>
                    <tr>
                        <td>Relación Variables Económicas</td>
                        <td><input type="number" name="relacionVariablesEconomicas" class="form-control" min="0" max="10" required></td>
                    </tr>
                    <tr>
                        <td>Factores de Equilibrio</td>
                        <td><input type="number" name="factoresEquilibrio" class="form-control" min="0" max="10" required></td>
                    </tr>
                    <tr>
                        <td>Factores de Comparabilidad</td>
                        <td><input type="number" name="factoresComparabilidad" class="form-control" min="0" max="10" required></td>
                    </tr>
                    <tr>
                        <td>Factores de Precisión</td>
                        <td><input type="number" name="factoresPrecisión" class="form-control" min="0" max="10" required></td>
                    </tr>
                    <tr>
                        <td>Factores de Periodicidad</td>
                        <td><input type="number" name="factoresPeriodicidad" class="form-control" min="0" max="10" required></td>
                    </tr>
                    <tr>
                        <td>Factores de Claridad</td>
                        <td><input type="number" name="factoresClaridad" class="form-control" min="0" max="10" required></td>
                    </tr>
                    <tr>
                        <td>Factores de Verificación</td>
                        <td><input type="number" name="factoresVerificación" class="form-control" min="0" max="10" required></td>
                    </tr>
                    <tr>
                        <td>Puntaje Total</td>
                        <td><input type="text" class="form-control" name="puntajeTotal" readonly></td>
                    </tr>
                </tbody>
            </table>
            <div class="mb-3">
                <label for="comentarios" class="form-label">Comentarios (opcional)</label>
                <textarea class="form-control" name="comentarios"></textarea>
            </div>
            <div class="mb-3">
                <input type="checkbox" name="aceptacionReglamento" required>
                <label for="aceptacionReglamento">Manifiesto estar conforme con el Reglamento de Jurado y no poseer vínculos directos con la organización o personas concursante, o competidores, que me impidan ser objetivo en la emisión de mi voto.</label>
            </div>
            <button type="submit" class="btn btn-primary">Enviar</button>
            <button type="submit" name="parcial" value="1" class="btn btn-secondary">Guardar y continuar más tarde</button>
        </form>
    </div>
</body>

</html>