<?php
    $id = session_status();

    if( $id == PHP_SESSION_NONE ) {
        session_start();
    }

    // checamos si ya está registrado el usuario.
    $registrado = isset($_SESSION['usuario_id']);

    // incluimos el PHP del PopOver del perfil.
    ob_start();
    include 'popover.php';
    $contenidoPopover = ob_get_clean();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="estilo.css" rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

    <title>Barra de navegación</title>
</head>
<body>
    <!-- barra de navegación -->
    <nav class="navbar navbar-expand-sm navbar-dark bg-dark">
        <div class="container-fluid">

            <!-- ícono de la página con título (al hacer clic regresa a la página principal) -->
            <a class="navbar-brand" href="javascript:void(0)">
                <img src="icono.png" style="width: 100px; height: 100px;" class="me-3">
                Kernel Library
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mynavbar">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mynavbar">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="catalogo.php">Catálogo</a>
                    </li>

                    <!-- menú de categorías -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">Categorías</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#">Sistemas operativos</a></li>
                            <li><a class="dropdown-item" href="#">Bases de datos</a></li>
                            <li><a class="dropdown-item" href="#">Programación orientada a objetos</a></li>
                            <li><a class="dropdown-item" href="#">Electrónica</a></li>
                            <li><a class="dropdown-item" href="#">Estructuras de datos</a></li>
                            <li><a class="dropdown-item" href="#">Tecnologías de internet</a></li>
                            <li><a class="dropdown-item" href="#">Redes de comptutadoras</a></li>
                            <li><a class="dropdown-item" href="#">Matemáticas</a></li>
                            <li><a class="dropdown-item" href="#">Inteligencia artificial</a></li>
                        </ul>
                    </li>
                </ul>

                <!-- carrito de compras -->
                <?php
                    // Si el usuario ya entró a su cuenta, se muestra el carrito.
                    if($registrado) {
                        echo '
                            <a class="navbar-brand" href="javascript:void(0)">
                                <img src="carrito.png" style="width: 50px; height: 50px;">
                            </a>
                        ';
                    }
                ?>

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

    <!-- JS para el "popover" -->
    <script>
        const popoverTrigger = document.getElementById('popoverPerfil');
        const popover = new bootstrap.Popover(popoverTrigger, {
            html: true,
            content: <?php echo json_encode($contenidoPopover); ?>
        });
    </script>
</body>
</html>