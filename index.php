<?php
    session_start();
    include 'conexion.php';

    // los 6 libros más recientes (se muestran en lista vertical bajo el carrusel).
    $resultado = mysqli_query($conn,
        "SELECT libroID, titulo, autor, publicacion, contraportada, portada, editorial, pais, cantidad, categoria
         FROM libro ORDER BY libroID DESC LIMIT 6");
    $libros = $resultado ? mysqli_fetch_all($resultado, MYSQLI_ASSOC) : [];
    mysqli_close($conn);

    // imágenes del carrusel (carpeta banners/): texto alternativo de cada una.
    $banners = [
        'banners/banner1.svg' => 'Kernel Library, tu librería de informática y computación',
        'banners/banner2.svg' => 'Redes y sistemas',
        'banners/banner3.svg' => 'Bases de datos',
        'banners/banner4.svg' => 'Compra fácil: añade al carrito y revisa tu historial',
    ];
    $volver = 'index.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="estilo.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <title>Kernel Library</title>
</head>
<body>
    <?php include 'header.php'; ?>

    <div class="container py-4">

        <!-- carrusel de imágenes -->
        <div id="carruselBanners" class="carousel slide carousel-fade shadow-lg mb-5" data-bs-ride="carousel" data-bs-interval="4500">
            <div class="carousel-indicators">
                <?php $i = 0; foreach( $banners as $img => $alt ): ?>
                    <button type="button" data-bs-target="#carruselBanners" data-bs-slide-to="<?php echo $i; ?>"
                            class="<?php echo $i === 0 ? 'active' : ''; ?>"></button>
                <?php $i++; endforeach; ?>
            </div>

            <div class="carousel-inner rounded">
                <?php $i = 0; foreach( $banners as $img => $alt ): ?>
                    <div class="carousel-item <?php echo $i === 0 ? 'active' : ''; ?>">
                        <img src="<?php echo htmlspecialchars($img); ?>" class="d-block w-100" alt="<?php echo htmlspecialchars($alt); ?>">
                    </div>
                <?php $i++; endforeach; ?>
            </div>

            <button class="carousel-control-prev" type="button" data-bs-target="#carruselBanners" data-bs-slide="prev">
                <span class="carousel-control-prev-icon"></span><span class="visually-hidden">Anterior</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carruselBanners" data-bs-slide="next">
                <span class="carousel-control-next-icon"></span><span class="visually-hidden">Siguiente</span>
            </button>
        </div>

        <!-- catálogo vertical -->
        <div class="card text-bg-dark border-secondary shadow-lg w-100 p-4 mx-auto" style="max-width: 950px; background-color: rgba(33, 37, 41, 0.85) !important; backdrop-filter: blur(5px); border-radius: 12px;">
            <h2 class="text-white text-center mb-4" style="font-family: 'Fira Code', monospace, sans-serif;">Novedades</h2>

            <?php if( $libros ): ?>
                <?php foreach( $libros as $row ): ?>
                    <?php include 'tarjeta_libro.php'; ?>
                <?php endforeach; ?>
                <div class="text-center mt-2">
                    <a href="catalogo.php" class="btn btn-primary">Ver catálogo completo</a>
                </div>
            <?php else: ?>
                <p class="text-center text-secondary py-3">Aún no hay libros registrados.</p>
            <?php endif; ?>
        </div>

        <?php if( !$registrado ): ?>
            <p class="text-center text-light mt-4">
                <a href="login.php" class="link-light">Inicia sesión</a> o
                <a href="sign-in.php" class="link-light">crea una cuenta</a> para comprar.
            </p>
        <?php endif; ?>
    </div>
</body>
</html>
