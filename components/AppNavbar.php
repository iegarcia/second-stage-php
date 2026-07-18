<?php
// Detectar usuario en sesión
$currentUser = $_SESSION['user'] ?? null;
?>

<nav class="navbar navbar-expand-lg bg-body-tertiary">
    <div class="container">
        <a class="navbar-brand text-decoration-none text-dark" href="<?php echo BASE_URL; ?>">
            Premios Sostenibilidad
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#basic-navbar-nav" aria-controls="basic-navbar-nav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="basic-navbar-nav">
            <ul class="navbar-nav me-auto">
                <?php if ($currentUser): ?>
                    <?php if (isAdmin()): ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="basic-nav-dropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Bienvenido <?php echo htmlspecialchars($currentUser['name']); ?>
                            </a>
                            <ul class="dropdown-menu" aria-labelledby="basic-nav-dropdown">
                                <li>
                                    <a class="dropdown-item" href="<?php echo BASE_URL; ?>panel">Panel de control</a>
                                </li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li>
                                    <a class="dropdown-item" href="<?php echo BASE_URL; ?>logout">Salir</a>
                                </li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo BASE_URL; ?>logout">Bienvenido <?php echo htmlspecialchars($currentUser['name']); ?> (Salir)</a>
                        </li>
                    <?php endif; ?>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo BASE_URL; ?>login">Iniciar sesión</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>