<?php
require_once __DIR__ . '/../../controllers/LoginController.php';

// Si ya está logueado, redirigir al home (no puede estar en login)
if (isLoggedIn()) {
    header('Location: ' . BASE_URL);
    exit;
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $resultado = procesarLogin($_POST);

    if ($resultado['success'] && $resultado['redirect']) {
        header('Location: ' . $resultado['redirect']);
        exit;
    }

    $message = $resultado['message'];
}
?>

<div>
    <h2>Iniciar sesion</h2>
    <div class="row justify-content-center mt-5">
        <div class="col-md-5">
            <div class="card border-0" style="background-color: unset;">
                <div class="card-body p-4">
                    <?php if ($message !== ''): ?>
                        <div class="alert alert-danger" role="alert">
                            <?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?>
                        </div>
                    <?php endif; ?>

                    <form method="post">
                        <div class="mb-3">
                            <input type="email" class="form-control" id="email" name="email" placeholder="mail@dominio.com" required>
                        </div>

                        <div class="mb-3">
                            <input type="password" class="form-control" id="password" name="password" placeholder="******" required>
                        </div>

                        <div class="text-center">
                            <button type="submit" class="btn btn-primary">Ingresar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>