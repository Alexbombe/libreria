<?php
    session_start();
    include 'categorias.php';

    // solo el administrador puede dar de alta libros.
    if( empty($_SESSION['admin']) ) {
        http_response_code(403);
        die('Acceso restringido.');
    }

    // abrimos la conexión.
    $conn = mysqli_connect("db", "usuario", "2004+Aa2004", "libreria");

    if( mysqli_connect_errno() ) {
        die("Failed to connect to MySQL: " . mysqli_connect_error());
    }

    $error = '';

    if( $_SERVER['REQUEST_METHOD'] === 'POST' ) {

        // obtenemos las variables del formulario.
        $titulo        = trim($_POST['titulo'] ?? '');
        $autor         = trim($_POST['autor'] ?? '');
        $editorial     = trim($_POST['editorial'] ?? '');
        $pais          = trim($_POST['pais'] ?? '');
        $contraportada = trim($_POST['contraportada'] ?? '');
        $cantidad      = (int) ($_POST['cantidad'] ?? 0);
        $categoria     = $_POST['categoria'] ?? '';

        if( !in_array($categoria, $CATEGORIAS, true) ) {
            $error = 'Categoría no válida.';
        }

        // validamos la fecha de publicación (formato YYYY-MM-DD).
        $fecha = date('Y-m-d', strtotime($_POST['publicacion'] ?? ''));

        // validamos y guardamos la portada.
        $dir = __DIR__ . '/portadas/';
        $permitidos = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];

        if( $error !== '' ) {
            // ya hay un error (categoría); no se sube nada.
        } elseif( !isset($_FILES['portada']) || $_FILES['portada']['error'] !== UPLOAD_ERR_OK ) {
            $error = 'Error al recibir la portada.';
        } else {
            $mime = mime_content_type($_FILES['portada']['tmp_name']);

            if( !isset($permitidos[$mime]) ) {
                $error = 'Formato de imagen no permitido.';
            } else {
                $nombre_unico = uniqid('libro_') . '.' . $permitidos[$mime];

                if( !move_uploaded_file($_FILES['portada']['tmp_name'], $dir . $nombre_unico) ) {
                    $error = 'No se pudo guardar la portada (revisa permisos de la carpeta).';
                }
            }
        }

        // solo insertamos si todo salió bien.
        if( $error === '' ) {
            // guardamos la ruta relativa, para usarla directo en <img src="...">.
            $ruta = 'portadas/' . $nombre_unico;

            $stmt = mysqli_prepare($conn,
                "INSERT INTO libro (titulo, autor, publicacion, contraportada, portada, cantidad, editorial, pais, categoria)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "sssssisss",
                $titulo, $autor, $fecha, $contraportada, $ruta, $cantidad, $editorial, $pais, $categoria);

            if( !mysqli_stmt_execute($stmt) ) {
                $error = 'Error al guardar: ' . mysqli_error($conn);
            }
        }
    }

    mysqli_close($conn);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="estilo.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

    <title>Libro registrado</title>
</head>
<body>
    <?php include 'header.php'; ?>

    <div class="container d-flex justify-content-center align-items-center py-5" style="min-height: calc(100vh - 90px);">
        <div class="card text-bg-dark border-secondary shadow-lg w-100 p-4" style="max-width: 650px; background-color: rgba(33, 37, 41, 0.85) !important; backdrop-filter: blur(5px); border-radius: 12px;">
            <?php if( $error === '' ): ?>
                <h1 class="text-white text-center">¡Libro registrado!</h1>
                <a href="altas.php" class="btn btn-primary mt-3">Registrar otro libro</a>
                <a href="modificar.php" class="btn btn-outline-light mt-2">Volver a la lista</a>
            <?php else: ?>
                <h1 class="text-white text-center">No se pudo registrar</h1>
                <p class="text-danger text-center"><?php echo htmlspecialchars($error); ?></p>
                <a href="altas.php" class="btn btn-outline-light mt-3">Volver al formulario</a>
                <a href="modificar.php" class="btn btn-outline-secondary mt-2">Volver a la lista</a>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>