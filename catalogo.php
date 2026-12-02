<?php
    session_start();

    include 'conexion.php';
    include 'categorias.php';

    // filtro por categoría (solo se acepta una categoría válida de la lista).
    $filtro = $_GET['categoria'] ?? '';
    if( !in_array($filtro, $CATEGORIAS, true) ) {
        $filtro = '';
    }

    // consulta de los libros (los más recientes primero).
    $cols = "libroID, titulo, autor, publicacion, contraportada, portada, editorial, pais, cantidad, categoria";
    if( $filtro !== '' ) {
        $stmt = mysqli_prepare($conn, "SELECT $cols FROM libro WHERE categoria = ? ORDER BY libroID DESC");
        mysqli_stmt_bind_param($stmt, "s", $filtro);
    } else {
        $stmt = mysqli_prepare($conn, "SELECT $cols FROM libro ORDER BY libroID DESC");
    }
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);

    // para regresar a esta misma página (con su filtro) después de añadir al carrito.
    $volver = 'catalogo.php' . ($filtro !== '' ? '?categoria=' . urlencode($filtro) : '');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="estilo.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

    <title>Catálogo</title>
</head>
<body>
    <?php include 'header.php'; ?>

    <div class="container d-flex justify-content-center align-items-center py-5" style="min-height: calc(100vh - 90px);">
        <div class="card text-bg-dark border-secondary shadow-lg w-100 p-4" style="max-width: 950px; background-color: rgba(33, 37, 41, 0.85) !important; backdrop-filter: blur(5px); border-radius: 12px;">

            <h2 class="text-white text-center mb-4" style="font-family: 'Fira Code', monospace, sans-serif; text-shadow: 0px 2px 6px rgba(0, 0, 0, 0.7);"><?php echo $filtro !== '' ? htmlspecialchars($filtro) : 'Catálogo'; ?></h2>

            <?php if( $filtro !== '' ): ?>
                <div class="text-center mb-3">
                    <a href="catalogo.php" class="btn btn-outline-light btn-sm">Ver todos los libros</a>
                </div>
            <?php endif; ?>

            <?php if( $resultado && mysqli_num_rows($resultado) > 0 ): ?>
                <?php while( $row = mysqli_fetch_assoc($resultado) ): ?>
                    <?php include 'tarjeta_libro.php'; ?>
                <?php endwhile; ?>
            <?php else: ?>
                <p class="text-center text-secondary py-3"><?php echo $filtro !== '' ? 'No hay libros en esta categoría todavía.' : 'No hay libros registrados en la base de datos.'; ?></p>
            <?php endif; ?>

        </div>
    </div>
</body>
</html>
<?php mysqli_close($conn); ?>