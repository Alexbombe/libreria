<?php
    if( session_status() == PHP_SESSION_NONE ) {
        session_start();
    }

    include_once 'categorias.php';

    // checamos si ya está registrado el usuario.
    $registrado = isset($_SESSION['usuario_id']);
    $esAdmin    = !empty($_SESSION['admin']);

    // solo un usuario normal (no administrador) puede comprar.
    $puedeComprar = $registrado && !$esAdmin;

    // cantidad de libros en el carrito (para la insignia).
    $enCarrito = 0;
    if( $puedeComprar ) {
        $c = mysqli_connect("db", "usuario", "2004+Aa2004", "libreria");
        if( $c ) {
            $st = mysqli_prepare($c, "SELECT COALESCE(SUM(cl.cantidad), 0)
                 FROM carrito c JOIN carrito_libro cl ON cl.carritoID = c.carritoID
                 WHERE c.usuarioID = ?");
            mysqli_stmt_bind_param($st, "i", $_SESSION['usuario_id']);
            mysqli_stmt_execute($st);
            mysqli_stmt_bind_result($st, $enCarrito);
            mysqli_stmt_fetch($st);
            mysqli_close($c);
        }
    }

    // incluimos el PHP del PopOver del perfil.
    ob_start();
    include 'popover.php';
    $contenidoPopover = ob_get_clean();
?>
<!-- barra de navegación (las páginas que la incluyen cargan Bootstrap) -->
<nav class="navbar navbar-expand-sm navbar-dark bg-dark">
    <div class="container-fluid">

        <!-- ícono de la página con título (al hacer clic regresa a la página principal) -->
        <a class="navbar-brand" href="index.php">
            <img src="icono.png" style="width: 100px; height: 100px;" class="me-3" alt="Logo">
            Kernel Library
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mynavbar">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mynavbar">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link" href="index.php">Inicio</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="catalogo.php">Catálogo</a>
                </li>

                <!-- menú de categorías -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">Categorías</a>
                    <ul class="dropdown-menu">
                        <?php foreach( $CATEGORIAS as $cat ): ?>
                            <li>
                                <a class="dropdown-item" href="catalogo.php?categoria=<?php echo urlencode($cat); ?>">
                                    <?php echo htmlspecialchars($cat); ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </li>

                <!-- historial de compras -->
                <?php if( $puedeComprar ): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="historial.php">Mi historial</a>
                    </li>
                <?php endif; ?>

                <!-- modificar el catálogo -->
                <?php if( $esAdmin ): ?>
                    <li class="nav-item">
                        <a class="nav-link" style="color: red;" href="modificar.php">Modificar catálogo</a>
                    </li>
                <?php endif; ?>
            </ul>

            <!-- carrito de compras -->
            <?php if( $puedeComprar ): ?>
                <a class="navbar-brand position-relative me-3" href="carrito.php" title="Carrito de compras">
                    <img src="carrito.png" style="width: 50px; height: 50px;" alt="Carrito">
                    <?php if( $enCarrito > 0 ): ?>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.6rem;">
                            <?php echo (int) $enCarrito; ?>
                        </span>
                    <?php endif; ?>
                </a>
            <?php endif; ?>

            <!-- perfil -->
            <a href="javascript:void(0)"
                id="popoverPerfil"
                tabindex="0"
                role="button"
                title="Opciones de perfil"
                data-bs-toggle="popover"
                data-bs-html="true"
                data-bs-trigger="focus"
                data-bs-placement="bottom">
                    <img src="perfil.png" style="width: 50px; height: 50px;" alt="Perfil">
            </a>

        </div>
    </div>
</nav>

<!-- mensaje de confirmación o error (carrito, compra, etc.) -->
<?php if( !empty($_SESSION['flash']) ): ?>
    <div class="container mt-3">
        <div class="alert alert-<?php echo htmlspecialchars($_SESSION['flash']['tipo']); ?> alert-dismissible fade show mb-0" role="alert">
            <?php echo htmlspecialchars($_SESSION['flash']['texto']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    </div>
    <?php unset($_SESSION['flash']); ?>
<?php endif; ?>

<!-- JS para el "popover" -->
<script>
    const popoverTrigger = document.getElementById('popoverPerfil');
    const popover = new bootstrap.Popover(popoverTrigger, {
        html: true,
        content: <?php echo json_encode($contenidoPopover); ?>
    });
</script>
