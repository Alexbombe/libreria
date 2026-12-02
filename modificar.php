<?php
    session_start();

    // solo el administrador puede ver esta página.
    if( empty($_SESSION['admin']) ) {
        http_response_code(403);
        die('Acceso restringido.');
    }

    include 'conexion.php';

    $resultado = mysqli_query($conn,
        "SELECT libroID, titulo, autor, editorial, pais, publicacion, categoria, cantidad, portada
         FROM libro ORDER BY libroID DESC");
    $libros = $resultado ? mysqli_fetch_all($resultado, MYSQLI_ASSOC) : [];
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

    <title>Modificar catálogo</title>
</head>
<body>
    <?php include 'header.php'; ?>

    <div class="container py-5">
        <div class="card text-bg-dark border-secondary shadow-lg p-4 mx-auto" style="max-width: 1100px; background-color: rgba(33, 37, 41, 0.85) !important; backdrop-filter: blur(5px); border-radius: 12px;">

            <!-- título y botón en la esquina superior derecha -->
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
                <h2 class="text-white mb-0" style="font-family: 'Fira Code', monospace, sans-serif;">
                    Libros registrados <span class="badge text-bg-secondary fs-6"><?php echo count($libros); ?></span>
                </h2>
                <a href="altas.php" class="btn btn-primary ms-auto">+ Registrar libro</a>
            </div>

            <?php if( $libros ): ?>
                <div class="table-responsive">
                    <table class="table table-dark table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Portada</th>
                                <th>Título</th>
                                <th>Autor</th>
                                <th>Editorial</th>
                                <th>Categoría</th>
                                <th>Publicación</th>
                                <th class="text-end">Existencias</th>
                                <th class="text-end">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach( $libros as $l ): ?>
                                <tr>
                                    <td><?php echo (int) $l['libroID']; ?></td>
                                    <td>
                                        <img src="<?php echo htmlspecialchars($l['portada']); ?>" alt="Portada"
                                             class="rounded" style="width: 45px; height: 60px; object-fit: cover;">
                                    </td>
                                    <td class="fw-bold"><?php echo htmlspecialchars($l['titulo']); ?></td>
                                    <td><?php echo htmlspecialchars($l['autor']); ?></td>
                                    <td><?php echo htmlspecialchars($l['editorial']); ?> <small class="text-secondary">(<?php echo htmlspecialchars($l['pais']); ?>)</small></td>
                                    <td>
                                        <?php if( !empty($l['categoria']) ): ?>
                                            <span class="badge text-bg-secondary"><?php echo htmlspecialchars($l['categoria']); ?></span>
                                        <?php else: ?>
                                            <span class="text-secondary">—</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo htmlspecialchars($l['publicacion']); ?></td>
                                    <td class="text-end">
                                        <?php if( (int) $l['cantidad'] > 0 ): ?>
                                            <?php echo (int) $l['cantidad']; ?>
                                        <?php else: ?>
                                            <span class="badge text-bg-danger">Agotado</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end text-nowrap">
                                        <a href="editar_libro.php?id=<?php echo (int) $l['libroID']; ?>" class="btn btn-outline-light btn-sm">Modificar</a>
                                        <form action="eliminar_libro.php" method="post" class="d-inline"
                                              onsubmit="return confirm('¿Eliminar «<?php echo htmlspecialchars(addslashes($l['titulo']), ENT_QUOTES); ?>»? Esta acción no se puede deshacer.');">
                                            <input type="hidden" name="libroID" value="<?php echo (int) $l['libroID']; ?>">
                                            <button class="btn btn-outline-danger btn-sm">Borrar</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p class="text-center text-secondary py-3">Todavía no hay libros registrados.</p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
