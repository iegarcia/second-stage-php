<?php
require_once __DIR__ . '/../../controllers/RankingController.php';

// Solo accesible para admin
if (!isAdmin()) {
    header('Location: ' . APP_URL . 'home');
    exit;
}

$ranking = obtenerRankingPorCategoria();
?>

<div>
    <h2 class="text-center">Ranking de categorías</h2>
    <p class="text-center">
        En esta sección vas a poder hacer el seguimiento de los puntajes
        acumulados de las categorías participantes
    </p>
    <hr />

    <?php if (!empty($ranking)): ?>
        <div class="mb-3">
            <a href="<?php echo APP_URL; ?>panel" class="btn btn-info">Volver al panel</a>
            <a href="<?php echo APP_URL; ?>exportar-ranking" class="btn btn-danger" target="_blank">
                Exportar a PDF
            </a>
        </div>
    <?php endif; ?>

    <?php if (empty($ranking)): ?>
        <a href="<?php echo APP_URL; ?>panel" class="btn btn-info">Volver al panel</a>
        <div class="alert alert-warning text-center" role="alert">
            No se registran puntajes o la cantidad es insuficiente para realizar el cálculo.
        </div>
    <?php else: ?>
        <?php foreach ($ranking as $categoria => $propuestas): ?>
            <div class="mb-5">
                <h3 class="text-center"><?php echo htmlspecialchars($categoria); ?></h3>

                <!-- PieChart -->
                <div class="d-flex justify-content-center mt-3">
                    <div style="position: relative; width: 100%; max-width: 1296px; height: 300px;">
                        <canvas data-proposals='<?php echo json_encode($propuestas); ?>' style="position: absolute; left: 0; top: 0; padding: 0; margin: 0;"></canvas>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

</div>

<script>
    // Esperar a que cargue Chart.js (incluido en pageEnd.php)
    document.addEventListener('DOMContentLoaded', function() {
        // Inicializar cada PieChart por categoría
        document.querySelectorAll('canvas[data-proposals]').forEach(function(canvas) {
            const proposals = JSON.parse(canvas.dataset.proposals);

            new Chart(canvas, {
                type: 'pie',
                data: {
                    labels: proposals.map(function(p) {
                        return p.name;
                    }),
                    datasets: [{
                        data: proposals.map(function(p) {
                            return p.value;
                        }),
                        // Sin backgroundColor fijo: Chart.js usa paleta por defecto
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    layout: {
                        padding: 0
                    },
                    plugins: {
                        legend: {
                            position: 'right',
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return context.label + ': ' + context.parsed.toFixed(2) + ' puntos';
                                }
                            }
                        }
                    }
                }
            });
        });
    });
</script>