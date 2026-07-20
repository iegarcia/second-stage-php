<?php
require_once __DIR__ . '/../../controllers/ChangePasswordController.php';
require_once __DIR__ . '/../../helpers/functions.php';

if (!isLoggedIn()) {
    header('Location: ' . BASE_URL . 'login');
    exit;
}

$resultado = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $resultado = procesarCambioPassword($_POST);
}
?>

<div>
    <h2>Cambiar contraseña</h2>

    <?php if (!empty($resultado['message'])): ?>
        <?php if ($resultado['success']): ?>
            <?php
            $countdownMessage = 'Contraseña cambiada. Redirigiendo al login...';
            showMessage($countdownMessage, 'success', BASE_URL . 'login', 4000);
            ?>
        <?php else: ?>
            <?php showMessage($resultado['message'], 'error', null, 3000); ?>
        <?php endif; ?>
    <?php endif; ?>

    <?php if (empty($resultado) || !$resultado['success']): ?>
        <div class="alert alert-info" role="alert">
            <strong>Importante:</strong> Una vez que cambies tu contraseña, tu sesión se va a cerrar y vas a tener que volver a iniciar sesión.
        </div>

        <div class="row justify-content-center mt-5">
            <div class="col-md-5">
                <div class="card border-0" style="background-color: transparent;">
                    <div class="card-body p-4">
                        <form method="post">
                            <div class="mb-3">
                                <input type="password" class="form-control" id="password_actual" name="password_actual" placeholder="Contraseña actual" required>
                            </div>

                            <div class="mb-3">
                                <input type="password" class="form-control" id="password_nueva" name="password_nueva" placeholder="Contraseña nueva (mín. 8 caracteres)" required>
                            </div>

                            <div class="mb-3">
                                <input type="password" class="form-control" id="password_confirmar" name="password_confirmar" placeholder="Confirmar contraseña nueva" required>
                            </div>

                            <div class="text-center">
                                <button type="submit" class="btn btn-primary">Cambiar contraseña</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>