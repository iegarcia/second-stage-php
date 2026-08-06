<?php
 // partials/pageStart.php
 // Partial: cabecera común (head + navbar)
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema Evaluaciones</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootswatch@5.3.3/dist/sandstone/bootstrap.min.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body style="background-color: #a6a1a121; min-height: 100vh;">

    <?php
     // Incluir navbar de forma robusta (desde partials hacia components)
     include_once __DIR__ . '/../components/AppNavbar.php';
    ?>
    <div class="container">