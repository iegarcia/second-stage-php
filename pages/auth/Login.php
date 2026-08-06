<?php
 $message = $_SESSION['flash']['message'] ?? '';
 if (isset($_SESSION['flash'])) {
 unset($_SESSION['flash']);
 }
?>

<div>
    <h2 class="text-center">Iniciar sesión</h2>
    <div class="row justify-content-center mt-5">
        <div class="col-md-5">
            <div class="card border-0" style="background-color: unset;">
                <div class="card-body p-4">
                    <?php if ($message !== ''): ?>
                        <div class="alert alert-danger"><?php echo htmlspecialchars($message); ?></div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" required autofocus>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Contrase&ntilde;a</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">Ingresar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
