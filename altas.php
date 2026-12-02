<?php
    session_start();
    include 'categorias.php';

    // solo el administrador puede dar de alta libros.
    if( empty($_SESSION['admin']) ) {
        http_response_code(403);
        die('Acceso restringido.');
    }
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="estilo.css" rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

    <title>Registrar libro</title>
</head>
<body>
    <?php include 'header.php'; ?>

    <div class="container d-flex justify-content-center align-items-center py-5" style="min-height: calc(100vh - 90px);">
        <div class="card text-bg-dark border-secondary shadow-lg w-100 p-4" style="max-width: 650px; background-color: rgba(33, 37, 41, 0.85) !important; backdrop-filter: blur(5px); border-radius: 12px;">
            <h2 class="text-white text-center mb-4" style="font-family: 'Fira Code', monospace, sans-serif; text-shadow: 0px 2px 6px rgba(0, 0, 0, 0.7);">Registro de libro</h2>

            <form action="db.php" method="POST" enctype="multipart/form-data">

                <!-- título -->
                <div class="mb-3">
                    <label for="titulo" class="form-label text-white fw-bold">Título:</label>
                    <input type="text" class="form-control bg-dark text-white border-secondary" id="titulo" placeholder="Ingrese el título" name="titulo" required>
                </div>

                <!-- autor -->
                <div class="mb-3">
                    <label for="autor" class="form-label text-white fw-bold">Autor:</label>
                    <input type="text" class="form-control bg-dark text-white border-secondary" id="autor" placeholder="Ingrese el autor" name="autor" required>
                </div>

                <!-- editorial -->
                <div class="mb-3">
                    <label for="editorial" class="form-label text-white fw-bold">Editorial:</label>
                    <input type="text" class="form-control bg-dark text-white border-secondary" id="editorial" placeholder="Ingrese la editorial" name="editorial" required>
                </div>

                <!-- categoría -->
                <div class="mb-3">
                    <label for="categoria" class="form-label text-white fw-bold">Categoría:</label>
                    <select class="form-select bg-dark text-white border-secondary" id="categoria" name="categoria" required>
                        <option value="" selected disabled>Seleccione una categoría</option>
                        <?php foreach( $CATEGORIAS as $cat ): ?>
                            <option value="<?php echo htmlspecialchars($cat); ?>"><?php echo htmlspecialchars($cat); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- país -->
                <div class="mb-3">
                    <label for="pais" class="form-label text-white fw-bold">País:</label>
                    <input type="text" class="form-control bg-dark text-white border-secondary" id="pais" placeholder="Ingrese el país de publicación" name="pais" required>
                </div>

                <!-- publicación -->
                <div class="mb-3">
                    <label for="publicacion" class="form-label text-white fw-bold">Fecha de publicación:</label>
                    <input type="date" class="form-control bg-dark text-white border-secondary" id="publicacion" name="publicacion" required>
                </div>

                <!-- cantidad -->
                <div class="mb-3">
                    <label for="cantidad" class="form-label text-white fw-bold">Cantidad disponible:</label>
                    <input type="number" class="form-control bg-dark text-white border-secondary" id="cantidad" placeholder="Ingrese la cantidad" name="cantidad" min="0" step="1" required>
                </div>

                <!-- portada -->
                <div class="mb-3">
                    <label for="portada" class="form-label text-white fw-bold">Portada:</label>
                    <input type="file" class="form-control bg-dark text-white border-secondary" id="portada" name="portada" accept="image/*" required>
                </div>

                <!-- contraportada (texto) -->
                <div class="mb-4">
                    <label for="contraportada" class="form-label text-white fw-bold">Contraportada:</label>
                    <textarea class="form-control bg-dark text-white border-secondary" id="contraportada" name="contraportada" rows="5" placeholder="Ingrese el texto de la contraportada"></textarea>
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-primary btn-lg">Guardar Libro</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>