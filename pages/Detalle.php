<?php
 require_once "controllers/DetalleController.php";

 $inscriptions = $_SESSION["inscriptions"];

 $attendeeDetails = array_filter($inscriptions, function ($a) use ($id) {
  return ($a["id"]) == $id;
 });

 $secondForm   = searchSecondForm(reset($attendeeDetails));
 $secondFormId = '';
 if ($secondForm !== false) {
  $secondFormId = $secondForm->entry_id;
  $cleanedData  = formatData($secondForm->fields);
 }
?>

<div>
    <!-- <div class="d-flex text-light spinner-container mt-4">
        <div class="spinner-border mt-4 spinner-size text-dark" role="status"></div>
        <h4 class="text-dark mt-3 mb-3">
            Obteniendo datos. Por favor espere...
        </h4>
    </div> -->

    <br />
    <h2 class="text-center text-decoration-underline" id="top">
        Presentación
    </h2>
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
            <?php foreach ($cleanedData as $initiative): ?>
                <li>
                    <strong><?php echo htmlspecialchars($initiative["name"]); ?></strong><br>

                    <?php if (esLink($initiative['value'])): ?>
                        <?php
                         $url = $initiative['value'];
                         if (! preg_match('/^https?:\/\//', $url)) {
                          $url = 'https://' . $url;
                         }
                        ?>
                        <a href="<?php echo htmlspecialchars($url); ?>" target="_blank" rel="noopener noreferrer">
                            Ver adjunto
                        </a>
                    <?php else: ?>
                        <?php echo htmlspecialchars($initiative['value']); ?>
                    <?php endif; ?>
                    <hr>
                </li>
            <?php endforeach; ?>
        </ul>
        <br />
        <a href="<?php echo BASE_URL ?>" class="btn btn-primary mb-5">Volver</a>
        <a href="<?php echo BASE_URL ?>formulario/<?php echo $secondFormId ?>">
            <button class="btn btn-success mb-5" id="evaluar"                                                                                                                                                                                                                                                     <?php echo $secondForm ? '' : 'disabled' ?>>
                Evaluar
            </button>
        </a>
    <?php else: ?>
        <div class="alert alert-info">
            El formulario se habilitará cuando los datos de la segunda instancia de inscripción estén disponibles
        </div>
        <div class="alert alert-danger">
            Ocurrió un error al obtener los registros o el participante no ha completado la postulación
        </div>
        <a href="<?php echo BASE_URL ?>" class="btn btn-primary mb-5">Volver</a>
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