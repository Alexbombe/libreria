<?php
    session_start();

    // abrimos la conexión.
    $conn = mysqli_connect("db", "usuario", "2004+Aa2004", "libreria");

    if( mysqli_connect_errno() ) {
        die("Failed to connect to MySQL: " . mysqli_connect_error());
    }

    // consulta de los libros (los más recientes primero).
    $sql = "SELECT libroID, titulo, autor, publicacion, contraportada, portada, editorial, pais, cantidad
        FROM libro
        ORDER BY libroID DESC";
    $resultado = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="estilo.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

    <title>Consultar libros</title>
</head>
<body>
    <?php include 'header.php'; ?>

    <div class="container d-flex justify-content-center align-items-center py-5" style="min-height: calc(100vh - 90px);">
        <div class="card text-bg-dark border-secondary shadow-lg w-100 p-4" style="max-width: 950px; background-color: rgba(33, 37, 41, 0.85) !important; backdrop-filter: blur(5px); border-radius: 12px;">

            <h2 class="text-white text-center mb-4" style="font-family: 'Fira Code', monospace, sans-serif; text-shadow: 0px 2px 6px rgba(0, 0, 0, 0.7);">Libros</h2>

            <?php if( $resultado && mysqli_num_rows($resultado) > 0 ): ?>
                <?php while( $row = mysqli_fetch_assoc($resultado) ): ?>
                    <div class="card text-bg-dark border-secondary mb-3 shadow p-3" style="background-color: rgba(33, 37, 41, 0.6) !important; border-radius: 10px;">
                        <div class="d-flex align-items-center">

                            <!-- portada -->
                            <div class="flex-shrink-0 me-4">
                                <img src="<?php echo htmlspecialchars($row['portada']); ?>"
                                     alt="Portada de <?php echo htmlspecialchars($row['titulo']); ?>"
                                     style="width: 120px; height: 160px; object-fit: cover; border-radius: 8px; border: 1px solid #6c757d; box-shadow: 0 4px 8px rgba(0,0,0,0.5);">
                            </div>

                            <!-- datos -->
                            <div class="flex-grow-1">
                                <h3 class="text-white mb-2 fw-bold" style="font-size: 1.5rem;">
                                    <?php echo htmlspecialchars($row['titulo']); ?>
                                </h3>
                                <p class="text-light mb-0" style="font-size: 1.1rem;">
                                    <strong>Autor:</strong> <?php echo htmlspecialchars($row['autor']); ?>
                                </p>
                                <p class="text-light mb-0">
                                    <small>
                                        <strong>Editorial:</strong> <?php echo htmlspecialchars($row['editorial']); ?>
                                        (<?php echo htmlspecialchars($row['pais']); ?>)
                                    </small>
                                </p>
                                <p class="text-light mb-0">
                                    <small><strong>Fecha de publicación:</strong> <?php echo htmlspecialchars($row['publicacion']); ?></small>
                                </p>
                                <p class="text-light mb-2">
                                    <small><strong>Disponibles:</strong> <?php echo (int) $row['cantidad']; ?></small>
                                </p>

                                <!-- contraportada (desplegable) -->
                                <?php if( !empty($row['contraportada']) ): ?>
                                    <button class="btn btn-outline-light btn-sm" type="button"
                                            data-bs-toggle="collapse"
                                            data-bs-target="#contra<?php echo (int) $row['libroID']; ?>">
                                        Ver contraportada
                                    </button>

                                    <div class="collapse mt-2" id="contra<?php echo (int) $row['libroID']; ?>">
                                        <div class="p-3 rounded border border-secondary text-light"
                                            style="background-color: rgba(0, 0, 0, 0.35); font-size: 0.95rem;">
                                            <?php echo nl2br(htmlspecialchars($row['contraportada'])); ?>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>

                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p class="text-center text-secondary py-3">No hay libros registrados en la base de datos.</p>
            <?php endif; ?>

        </div>
    </div>
</body>
</html>
<?php mysqli_close($conn); ?>