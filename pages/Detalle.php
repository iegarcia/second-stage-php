<?php
 require_once __DIR__ . '/../controllers/DetalleController.php';
 require_once __DIR__ . '/../components/AuthHelper.php';

 $inscriptions = $_SESSION["inscriptions"] ?? [];

 $attendeeDetails = array_filter($inscriptions, function ($a) use ($id) {
 return ($a["id"]) == $id;
 });
 $attendeeDetails = reset($attendeeDetails) ?: null; // Achicar array
 $secondFormId    = '';
 $cleanedData     = null;

 if (isReport($attendeeDetails)) {
 $secondForm = searchReportsData($attendeeDetails);
 if ($secondForm) {
  $secondFormId = $secondForm["id"];
  $cleanedData  = $secondForm;
 }
 } else {
 $secondForm = searchSecondForm($attendeeDetails);
 if ($secondForm !== false && $secondForm !== null) {
  $secondFormId = $secondForm['entry_id'];
  $cleanedData  = formatData($secondForm['fields']);
 }
 }

 // Determinar URL de evaluación según categoría
 function getEvalUrl($category, $secondFormId)
 {
 $cat = strtolower($category);

 if (strpos($cat, 'reporte integrado') !== false) {
  return APP_URL . 'integrado/' . $secondFormId;
 } elseif (strpos($cat, 'innovación') !== false || strpos($cat, 'innovacion') !== false) {
  return APP_URL . 'innovacion/' . $secondFormId;
 } elseif (strpos($cat, 'reporte de sostenibilidad') !== false || strpos($cat, 'sostenibilidad') !== false) {
  return APP_URL . 'sostenibilidad/' . $secondFormId;
 } else {
  // Primera instancia (Grandes Empresas, PYMES, etc.)
  return APP_URL . 'formulario/' . $secondFormId;
 }
 }

 $evalUrl = getEvalUrl($attendeeDetails['category'] ?? '', $secondFormId);

 // Calcular completitud de la propuesta
 $totalQuestions = 0;
 $emptyQuestions = 0;
 if (is_array($cleanedData)) {
 $idx = 1;
 while (isset($cleanedData["question_{$idx}_value"])) {
  $totalQuestions++;
  if (trim((string) ($cleanedData["question_{$idx}_value"] ?? '')) === '') {
   $emptyQuestions++;
  }
  $idx++;
 }
 }
?>

<div>
    <br />
    <h2 class="text-center text-decoration-underline" id="top">
        Presentación
    </h2>

    <?php if ($totalQuestions > 0): ?>
        <?php if ($emptyQuestions > 0): ?>
            <div class="alert alert-info text-center" role="alert">
                <strong>Faltan completar <?php echo $emptyQuestions; ?> de <?php echo $totalQuestions; ?> preguntas.</strong>
                La propuesta está disponible para evaluar, sin embargo, faltan algunos datos.
            </div>
        <?php else: ?>
            <div class="alert alert-success text-center" role="alert">
                Propuesta completa. <?php echo $totalQuestions; ?> preguntas respondidas.
            </div>
        <?php endif; ?>
    <?php endif; ?>

    <hr />
    <?php if ($secondForm): ?>
        <button class="btn btn-danger mb-3" onclick="window.print()">
            Exportar a PDF
        </button>
        <div class="sticky-buttons-container">
            <button class="btn btn-warning mb-3" onclick="scrollToSection('top')">
                <svg
                    stroke="currentColor"
                    fill="currentColor"
                    stroke-width="0"
                    viewBox="0 0 1024 1024"
                    height="1em"
                    width="1em"
                    xmlns="http://www.w3.org/2000/svg">
                    <path d="M868 545.5L536.1 163a31.96 31.96 0 0 0-48.3 0L156 545.5a7.97 7.97 0 0 0 6 13.2h81c4.6 0 9-2 12.1-5.5L474 300.9V864c0 4.4 3.6 8 8 8h60c4.4 0 8-3.6 8-8V300.9l218.9 252.3c3 3.5 7.4 5.5 12.1 5.5h81c6.8 0 10.5-8 6-13.2z"></path>
                </svg>
            </button>
            <button class="btn btn-warning mb-5" onclick="scrollToSection('evaluar')">
                <svg
                    stroke="currentColor"
                    fill="currentColor"
                    stroke-width="0"
                    viewBox="0 0 1024 1024"
                    height="1em"
                    width="1em"
                    xmlns="http://www.w3.org/2000/svg">
                    <path d="M862 465.3h-81c-4.6 0-9 2-12.1 5.5L550 723.1V160c0-4.4-3.6-8-8-8h-60c-4.4 0-8 3.6-8 8v563.1L255.1 470.8c-3-3.5-7.4-5.5-12.1-5.5h-81c-6.8 0-10.5 8.1-6 13.2L487.9 861a31.96 31.96 0 0 0 48.3 0L868 478.5c4.5-5.2.8-13.2-6-13.2z"></path>
                </svg>
            </button>
        </div>
        <ul>
            <li><strong>Nombre</strong><br><?php echo htmlspecialchars($cleanedData['name']) ?></li>
            <hr>
            <li><strong>Email</strong><br><?php echo htmlspecialchars($cleanedData['email']) ?></li>
            <hr>
            <li><strong>Empresa</strong><br><?php echo htmlspecialchars($cleanedData['company']) ?></li>
            <hr>
            <li>
                <strong>
                    <?php
                     if (isReport($attendeeDetails)) {
                      echo 'Nombre del Reporte';
                     } else {
                      echo 'Nombre de la iniciativa';
                     }
                    ?>
                </strong><br>
                <?php
                 if (isReport($attendeeDetails)) {
                  echo htmlspecialchars($cleanedData['report']);
                 } else {
                  echo htmlspecialchars($cleanedData['initiative']);
                 }
                ?>
            </li>
            <hr>

            <li><strong>Categoría</strong><br><?php echo htmlspecialchars($cleanedData['category']) ?></li>
            <hr>

            <?php if (isReport($attendeeDetails)): ?>
                <li>
                    <strong>Link del Reporte</strong><br>
                    <?php if (esLink($cleanedData['report_url'])): ?>
                        <?php
                         $url = $cleanedData['report_url'];
                         if (! preg_match('/^https?:\/\//', $url)) {
                          $url = 'https://' . $url;
                         }
                        ?>
                        <a href="<?php echo htmlspecialchars($url) ?>" target="_blank" rel="noopener noreferrer">Ver adjunto</a>
                    <?php else: ?>
                        <?php echo htmlspecialchars($cleanedData['report_url']) ?>
                    <?php endif; ?>
                </li>
                <hr>
                <li>
                    <strong>Declaración Jurada</strong><br>
                    <?php if (esLink($cleanedData['report_ddjj'])): ?>
                        <?php
                         $url = $cleanedData['report_ddjj'];
                         if (! preg_match('/^https?:\/\//', $url)) {
                          $url = 'https://' . $url;
                         }
                        ?>
                        <a href="<?php echo htmlspecialchars($url) ?>" target="_blank" rel="noopener noreferrer">Ver adjunto</a>
                    <?php else: ?>
                        <?php echo htmlspecialchars($cleanedData['report_ddjj']) ?>
                    <?php endif; ?>
                </li>
                <hr>
            <?php endif; ?>

            <?php
             $contador       = 1;
             $totalQuestions = 0;
             $emptyQuestions = 0;

             // Títulos de sección para formularios de primera instancia (no reportes).
             // Equivalentes a React idx 7, 11, 15, 17 (idx = $contador + 4)
             $sectionTitles = [];
             if (! isReport($attendeeDetails)) {
              $sectionTitles = [
               3  => 'Impacto Ambiental',
               7  => 'Impacto Social',
               11 => 'Impacto Económico',
               13 => 'Marco general de la iniciativa',
              ];
             }

             while (
              isset($cleanedData["question_{$contador}_title"]) &&
              isset($cleanedData["question_{$contador}_value"])
             ):
              $title = $cleanedData["question_{$contador}_title"];
              $value = $cleanedData["question_{$contador}_value"];
              $totalQuestions++;

              $isEmpty = trim((string) $value) === '';
              if ($isEmpty) {
               $emptyQuestions++;
              }

              // Mostrar título de sección si corresponde
              if (isset($sectionTitles[$contador])) {
             ?>
                <br />
                <h3><?php echo htmlspecialchars($sectionTitles[$contador]); ?></h3> <br />
            <?php
              }
            ?>
                <li>
                    <strong><?php echo htmlspecialchars($title) ?></strong><br>

                    <?php if ($isEmpty): ?>
                        <span class="badge bg-danger text-light">
                            Falta completar
                        </span>
                    <?php elseif (esLink($value)): ?>
                        <?php
                         $url = $value;
                         if (! preg_match('/^https?:\/\//', $url)) {
                          $url = 'https://' . $url;
                         }
                        ?>
                        <a href="<?php echo htmlspecialchars($url) ?>" target="_blank" rel="noopener noreferrer">
                            Ver adjunto
                        </a>
                    <?php else: ?>
                        <?php
                         // Formato de texto: convertir saltos de línea a <br>
                         $valueHtml = nl2br(htmlspecialchars($value));
                         echo $valueHtml;
                        ?>
                    <?php endif; ?>

                    <hr>
                </li>
            <?php
             $contador++;
             endwhile;
            ?>
        </ul>
        <br />
        <a href="<?php echo APP_URL ?>home" class="btn btn-primary mb-5">Volver</a>
        <a href="<?php echo $evalUrl ?>">
            <button class="btn btn-success mb-5" id="evaluar" <?php echo $secondForm ? '' : 'disabled' ?>>
                <?php echo isAuditor() ? 'Auditar' : 'Evaluar'; ?>
            </button>
        </a>
    <?php else: ?>
        <div class="alert alert-info">
            El formulario se habilitará cuando los datos de la segunda instancia de inscripción estén disponibles
        </div>
        <a href="<?php echo APP_URL ?>home" class="btn btn-primary mb-5">Volver</a>
    <?php endif; ?>
</div>

</div>

<script>
    const scrollToSection = (id) => {
        const element = document.getElementById(id);
        if (element) element.scrollIntoView({
            behavior: "smooth"
        });
    };
</script>