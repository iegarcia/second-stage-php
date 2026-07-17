<?php
// Destruir sesión PHP
$_SESSION = array();
session_destroy();
?>

<div>
    <h2>Cerrar sesión</h2>
    <div class="row justify-content-center mt-5">
        <div class="col-md-5">
            <div class="card border-0" style="background-color: transparent;">
                <div class="card-body p-4 text-center">
                    <div class="alert alert-success" role="alert">
                        <strong>Sesión cerrada correctamente.</strong>
                    </div>
                    <p>Serás redirigido al inicio de sesión en unos segundos...</p>
                    <a href="<?php echo BASE_URL; ?>login" class="btn btn-primary">Ir al login</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    setTimeout(function() {
        window.location.href = '<?php echo BASE_URL; ?>login';
    }, 3000);
</script>