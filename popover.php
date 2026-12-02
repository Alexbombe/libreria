<?php
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }
?>
<?php if (isset($_SESSION['usuario_id'])): ?>
    <div class="d-grid gap-2">
        <span class="small text-muted text-center">
            Hola, <?php echo htmlspecialchars($_SESSION['nombre'] ?? 'Usuario'); ?>
        </span>
        <?php if (empty($_SESSION['admin'])): ?>
            <a href="carrito.php" class="btn btn-outline-primary btn-sm">Mi carrito</a>
            <a href="historial.php" class="btn btn-outline-secondary btn-sm">Mi historial</a>
        <?php endif; ?>
        <a href="logout.php" class="btn btn-outline-danger btn-sm">Cerrar sesión</a>
    </div>
<?php else: ?>
    <div class="d-grid gap-2">
        <a href="login.php" class="btn btn-primary btn-sm">Iniciar sesión</a>
        <a href="sign-in.php" class="btn btn-outline-secondary btn-sm">Registrarse</a>
        <a href="admin.php" class="small text-center">¿Eres administrador?</a>
    </div>
<?php endif; ?>
