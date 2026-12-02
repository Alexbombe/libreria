<?php
    session_start();

    // vaciamos las variables de sesión.
    $_SESSION = [];

    // borramos la cookie de sesión del navegador.
    if( ini_get('session.use_cookies') ) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }

    // destruimos la sesión en el servidor.
    session_destroy();

    // iniciamos una sesión nueva y vacía, para que header.php pueda leerla sin errores.
    session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- regresa al inicio de sesión a los 3 segundos -->
    <meta http-equiv="refresh" content="3;url=login.php">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="estilo.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

    <title>Sesión cerrada</title>
</head>
<body>
    <?php include 'header.php'; ?>

    <div class="container d-flex justify-content-center align-items-center py-5" style="min-height: calc(100vh - 90px);">
        <div class="card text-bg-dark border-secondary shadow-lg w-100 p-4 text-center" style="max-width: 650px; background-color: rgba(33, 37, 41, 0.85) !important; backdrop-filter: blur(5px); border-radius: 12px;">
            <h1 class="text-white">Sesión cerrada</h1>
            <p class="text-light">Has cerrado sesión correctamente. Serás redirigido en unos segundos.</p>
            <div class="d-flex justify-content-center gap-2">
                <a href="login.php" class="btn btn-primary">Iniciar sesión</a>
                <a href="catalogo.php" class="btn btn-outline-light">Ver catálogo</a>
            </div>
        </div>
    </div>
</body>
</html>