<?php
// ReporteIntegrado.php
// Formulario para Reporte Integrado

include_once __DIR__ . '/../../components/AppNavbar.php';
include_once __DIR__ . '/../../components/CheckUser.php';
include_once __DIR__ . '/../../components/ProtectedRoutes.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $datos = [
        'personaEmpresaOrganizacion' => $_POST['personaEmpresaOrganizacion'] ?? '',
        'nombreAnioReporte' => $_POST['nombreAnioReporte'] ?? '',
        'juez' => $_POST['juez'] ?? '',
        'categoria' => 'Reporte Integrado',
        'puntajes' => [
            'descripcionGeneral' => $_POST['descripcionGeneral'] ?? '',
            'gobiernoCorporativo' => $_POST['gobiernoCorporativo'] ?? '',
            'modeloNegocio' => $_POST['modeloNegocio'] ?? '',
            'riesgosOportunidades' => $_POST['riesgosOportunidades'] ?? '',
            'estrategiaRecursos' => $_POST['estrategiaRecursos'] ?? '',
            'desempeno' => $_POST['desempeno'] ?? '',
            'perspectivasFuturas' => $_POST['perspectivasFuturas'] ?? '',
            'basesElaboracionPresentacion' => $_POST['basesElaboracionPresentacion'] ?? '',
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
    <title>Reporte Integrado</title>
    <link rel="stylesheet" href="/assets/css/bootstrap.min.css">
</head>

<body>

    <div class="container mt-4">
        <h4 class="text-cian">Premio BritCham Argentina al Liderazgo Sostenible 2023</h4>
        <h4><strong>Planilla de Evaluación</strong></h4>
        <span><strong>REPORTE INTEGRADO</strong></span>
        <?php if (isset($mensaje)) {
            echo "<div class='alert alert-success'>$mensaje</div>";
        } ?>
        <form method="POST">
            <div class="mb-3">
                <label for="personaEmpresaOrganizacion" class="form-label">Nombre Empresa / Organización</label>
                <input type="text" class="form-control" name="personaEmpresaOrganizacion" required>
            </div>
            <div class="mb-3">
                <label for="nombreAnioReporte" class="form-label">Nombre - Año del Reporte</label>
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
                        <th>Intervalo puntaje</th>
                        <th>Puntaje</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Descripción general de la organización y de su entorno externo</td>
                        <td>0-3</td>
                        <td><select name="descripcionGeneral" class="form-control" required>
                                <option value="">Seleccione</option>
                                <option value="0">0</option>
                                <option value="1">1</option>
                                <option value="2">2</option>
                                <option value="3">3</option>
                            </select></td>
                    </tr>
                    <tr>
                        <td>Gobierno Corporativo</td>
                        <td>0-3</td>
                        <td><select name="gobiernoCorporativo" class="form-control" required>
                                <option value="">Seleccione</option>
                                <option value="0">0</option>
                                <option value="1">1</option>
                                <option value="2">2</option>
                                <option value="3">3</option>
                            </select></td>
                    </tr>
                    <tr>
                        <td>Modelo de Negocio</td>
                        <td>0-3</td>
                        <td><select name="modeloNegocio" class="form-control" required>
                                <option value="">Seleccione</option>
                                <option value="0">0</option>
                                <option value="1">1</option>
                                <option value="2">2</option>
                                <option value="3">3</option>
                            </select></td>
                    </tr>
                    <tr>
                        <td>Riesgos y oportunidades</td>
                        <td>0-3</td>
                        <td><select name="riesgosOportunidades" class="form-control" required>
                                <option value="">Seleccione</option>
                                <option value="0">0</option>
                                <option value="1">1</option>
                                <option value="2">2</option>
                                <option value="3">3</option>
                            </select></td>
                    </tr>
                    <tr>
                        <td>Estrategia y asignación de recursos</td>
                        <td>0-3</td>
                        <td><select name="estrategiaRecursos" class="form-control" required>
                                <option value="">Seleccione</option>
                                <option value="0">0</option>
                                <option value="1">1</option>
                                <option value="2">2</option>
                                <option value="3">3</option>
                            </select></td>
                    </tr>
                    <tr>
                        <td>Desempeño</td>
                        <td>0-3</td>
                        <td><select name="desempeno" class="form-control" required>
                                <option value="">Seleccione</option>
                                <option value="0">0</option>
                                <option value="1">1</option>
                                <option value="2">2</option>
                                <option value="3">3</option>
                            </select></td>
                    </tr>
                    <tr>
                        <td>Perspectivas futuras</td>
                        <td>0-3</td>
                        <td><select name="perspectivasFuturas" class="form-control" required>
                                <option value="">Seleccione</option>
                                <option value="0">0</option>
                                <option value="1">1</option>
                                <option value="2">2</option>
                                <option value="3">3</option>
                            </select></td>
                    </tr>
                    <tr>
                        <td>Bases para la elaboración y presentación</td>
                        <td>0-3</td>
                        <td><select name="basesElaboracionPresentacion" class="form-control" required>
                                <option value="">Seleccione</option>
                                <option value="0">0</option>
                                <option value="1">1</option>
                                <option value="2">2</option>
                                <option value="3">3</option>
                            </select></td>
                    </tr>
                    <tr>
                        <td>PUNTAJE MAXIMO: 24</td>
                        <td></td>
                        <td><input type="text" class="form-control" name="puntajeTotal" readonly></td>
                    </tr>
                </tbody>
            </table>
            <div class="mb-3">
                <label for="comentarios" class="form-label">Comentarios (utilizar como excepción)</label>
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