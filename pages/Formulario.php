<?php

// Simulación del usuario logueado
// $user = json_decode($_SESSION['userData'] ?? '{"name":"Juez Demo","role":"jurado"}', true);

// // Funciones auxiliares (equivalentes a las de JS)
// function showMessage($msg, $type = "info")
// {
//     echo "<div class='alert alert-$type'>$msg</div>";
// }

// function validateScore($score)
// {
//     return $score >= 0 && $score <= 25;
// }

// function validateMentionScore($score)
// {
//     return $score >= 1 && $score <= 10;
// }

// function isClosed($role, $parcial)
// {
//     return ($role !== "admin" && !$parcial);
// }

// Si viene un POST del formulario
// if ($_SERVER['REQUEST_METHOD'] === 'POST') {
//     $datos = $_POST;
//     $parcial = isset($_POST['guardar_parcial']) ? true : false;

//     // Validaciones básicas
//     $total = intval($_POST['iniciativaGeneral']) + intval($_POST['gestionAmbiental']) +
//         intval($_POST['gestionSocial']) + intval($_POST['gestionEconomica']);

//     if (!$parcial && empty($_POST['aceptacionReglamento'])) {
//         showMessage("Debe aceptar el reglamento antes de enviar.", "danger");
//     } else {
//         // Guardar en base de datos
//         $filename = "evaluaciones/" . str_replace(" ", "_", $_POST['iniciativa']) . "-" . $user['name'] . ".json";
//         $datos['puntajeTotal'] = $total;
//         $datos['parcial'] = $parcial;

//         file_put_contents($filename, json_encode($datos, JSON_PRETTY_PRINT));
//         showMessage("Datos guardados correctamente.", "success");
//     }
// }
?>
<style>
    .form-header-title {
        font-weight: bold;
        text-transform: uppercase;
        text-align: center;
    }

    .bg-darkGreen {
        background-color: #004d40 !important;
    }

    .text-light {
        color: #fff !important;
    }

    .text-yellow {
        color: #ffc107 !important;
    }

    .light-emphasis {
        background-color: #f8f9fa;
    }

    .emphasis {
        background-color: #e3d7f3;
        font-weight: bold;
    }

    .text-dark {
        color: #212529 !important;
    }

    .table td {
        vertical-align: top;
    }

    .score-description {
        font-size: 0.85em;
        color: #555;
    }

    textarea {
        resize: vertical;
    }
</style>

<div class="form-container">

    <div class="logo-container">
        <img src="https://premiosostenibilidad.com.ar/wp-content/uploads/2025/05/INSCRIPCIONES-1536x384.webp" alt="Logo">
    </div>

    <div class="form-header">
        <h6 class="form-header-title">
            PREMIO BRITCHAM ARGENTINA AL LIDERAZGO SOSTENIBLE 2023
        </h6>
        <h6 class="form-header-title">
            PLANILLA DE EVALUACIÓN - PRIMERA INSTANCIA
        </h6>
        <p>
            Categoría participación: <span class="text-yellow text-uppercase"><strong>Cargando...</strong></span>
        </p>
    </div>

    <form>
        <h6><strong>DATOS PARTICIPANTE</strong></h6>

        <table class="table table-bordered">
            <tbody>
                <tr>
                    <td><label>Persona / Empresa / Organización:</label></td>
                    <td>Cargando...</td>
                </tr>
                <tr>
                    <td><label>Nombre Iniciativa:</label></td>
                    <td>Cargando...</td>
                </tr>
            </tbody>
        </table>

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
                        <strong>1. Iniciativa General</strong> (máx. 25 puntos)
                        <p class="score-description">
                            Cruza horizontalmente las 3 dimensiones: ambiental, social y económica.<br><br>
                            Innovación | Escalabilidad | Replicabilidad | Contribución a los ODS y sus metas |
                            Herramientas de medición de impacto | Enfoque de largo plazo | Resultados 2021 a la fecha
                        </p>
                    </td>
                    <td><input type="number" class="form-control light-emphasis" min="0" max="25"></td>
                </tr>

                <tr>
                    <td><strong>Dimensión Gestión Ambiental</strong> (máx. 25 puntos)</td>
                    <td><input type="number" class="form-control light-emphasis" min="0" max="25"></td>
                </tr>

                <tr>
                    <td><strong>Dimensión Gestión Social</strong> (máx. 25 puntos)</td>
                    <td><input type="number" class="form-control light-emphasis" min="0" max="25"></td>
                </tr>

                <tr>
                    <td><strong>Dimensión Gestión Económica</strong> (máx. 25 puntos)</td>
                    <td><input type="number" class="form-control light-emphasis" min="0" max="25"></td>
                </tr>

                <tr>
                    <td><strong>PUNTAJE TOTAL:</strong></td>
                    <td><input type="text" class="form-control emphasis" readonly></td>
                </tr>
            </tbody>
        </table>

        <div class="mb-3">
            <label><strong>¿Considera que la Iniciativa merece ser premiada?</strong></label>
            <textarea class="form-control light-emphasis" rows="3" placeholder="Responder SI o NO y justificar brevemente"></textarea>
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
                        <textarea class="form-control emphasis mb-2" rows="3" placeholder="Breve justificación"></textarea>
                        <input type="number" class="form-control emphasis" min="1" max="10" placeholder="Puntaje otorgado">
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
                        <textarea class="form-control emphasis mb-2" rows="3" placeholder="Breve justificación"></textarea>
                        <input type="number" class="form-control emphasis" min="1" max="10" placeholder="Puntaje otorgado">
                    </td>
                </tr>
            </tbody>
        </table>

        <div class="mb-3">
            <label><strong>COMENTARIOS</strong> (opcional)</label>
            <textarea class="form-control text-dark" style="background-color:#b18fcc;" rows="3"></textarea>
        </div>

        <div class="form-check mb-4">
            <input type="checkbox" class="form-check-input" id="aceptacionReglamento">
            <label for="aceptacionReglamento" class="form-check-label text-semibold">
                Manifiesto estar conforme con el Reglamento de Jurado y no poseer vínculos directos con la organización o personas concursantes, o competidores, que me impidan ser objetivo en la emisión de mi voto.
            </label>
        </div>

        <div class="btn-group">
            <a href="#" class="btn btn-info">Atrás</a>
            <div>
                <button type="submit" class="btn btn-primary">Enviar</button>
                <button type="button" class="btn btn-secondary">Guardar y continuar más tarde</button>
            </div>
        </div>
    </form>

</div>