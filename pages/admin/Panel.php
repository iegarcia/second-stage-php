<?php
// Solo accesible para admin
if (!isAdmin()) {
    header('Location: ' . BASE_URL);
    exit;
}
?>

<div>
    <h2 class="text-center">Panel de control del administrador</h2>
    <hr />

    <div class="row justify-content-around">
        <!-- Asignar Jueces y auditores -->
        <div class="col-md-3 mb-3">
            <div class="card text-white bg-warning h-100">
                <a href="<?php echo BASE_URL; ?>registro-jueces-auditores" class="text-decoration-none text-light">
                    <div class="card-body">
                        <h5 class="card-title">Asignar Jueces y auditores</h5>
                        <p class="card-text">Elija las personas encargadas de evaluar las propuestas</p>
                    </div>
                </a>
            </div>
        </div>

        <!-- Ranking de categorías -->
        <div class="col-md-3 mb-3">
            <div class="card text-white bg-info h-100">
                <a href="<?php echo BASE_URL; ?>ranking" class="text-decoration-none text-light">
                    <div class="card-body">
                        <h5 class="card-title">Ranking de categorías</h5>
                        <p class="card-text">Visualice cómo va avanzando la evaluación</p>
                    </div>
                </a>
            </div>
        </div>
    </div>

    <hr />

    <!-- Zona de peligro -->
    <div class="border border-2 border-danger p-3">
        <h3 class="text-center">Zona de peligro</h3>
        <hr />
        <div class="alert alert-primary text-center" role="alert">
            Esta sección incluye lo relacionado a manipulación de la base de datos. Proceda con precaución.
        </div>
        <div class="d-flex justify-content-center gap-2">
            <a href="<?php echo BASE_URL; ?>exportar-backup" class="btn btn-success">Exportar datos (ZIP)</a>
            <button type="button" class="btn btn-danger" disabled>Borrar base de datos</button>
        </div>
    </div>
</div>

<br />
<a href="<?php echo BASE_URL; ?>" class="btn btn-info">Volver</a>
</div>