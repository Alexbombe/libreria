<?php
    session_start();
    include 'categorias.php';

    // solo el administrador puede modificar libros.
    if( empty($_SESSION['admin']) ) {
        http_response_code(403);
        die('Acceso restringido.');
    }

    include 'conexion.php';

    $id    = (int) ($_GET['id'] ?? $_POST['libroID'] ?? 0);
    $error = '';

    // borra un archivo de portada solo si está en portadas/ y ningún otro libro lo usa.
    function borrarPortada($conn, $ruta, $excepto) {
        if( strpos($ruta, 'portadas/') !== 0 || strpos($ruta, '..') !== false ) return;
        $st = mysqli_prepare($conn, "SELECT COUNT(*) FROM libro WHERE portada = ? AND libroID <> ?");
        mysqli_stmt_bind_param($st, "si", $ruta, $excepto);
        mysqli_stmt_execute($st);
        mysqli_stmt_bind_result($st, $usos);
        mysqli_stmt_fetch($st);
        mysqli_stmt_close($st);
        if( $usos == 0 && is_file(__DIR__ . '/' . $ruta) ) {
            @unlink(__DIR__ . '/' . $ruta);
        }
    }

    // cargamos el libro actual.
    $st = mysqli_prepare($conn, "SELECT * FROM libro WHERE libroID = ?");
    mysqli_stmt_bind_param($st, "i", $id);
    mysqli_stmt_execute($st);
    $libro = mysqli_fetch_assoc(mysqli_stmt_get_result($st));
    mysqli_stmt_close($st);

    if( !$libro ) {
        $_SESSION['flash'] = ['tipo' => 'danger', 'texto' => 'El libro no existe.'];
        header('Location: modificar.php');
        exit;
    }

    if( $_SERVER['REQUEST_METHOD'] === 'POST' ) {
        $titulo        = trim($_POST['titulo'] ?? '');
        $autor         = trim($_POST['autor'] ?? '');
        $editorial     = trim($_POST['editorial'] ?? '');
        $pais          = trim($_POST['pais'] ?? '');
        $contraportada = trim($_POST['contraportada'] ?? '');
        $cantidad      = max(0, (int) ($_POST['cantidad'] ?? 0));
        $categoria     = $_POST['categoria'] ?? '';
        $fecha         = date('Y-m-d', strtotime($_POST['publicacion'] ?? ''));
        $ruta          = $libro['portada'];
        $portadaNueva  = false;

        if( $titulo === '' || $autor === '' ) {
            $error = 'El título y el autor son obligatorios.';
        } elseif( !in_array($categoria, $CATEGORIAS, true) ) {
            $error = 'Categoría no válida.';
        }

        // portada nueva (opcional).
        if( $error === '' && isset($_FILES['portada']) && $_FILES['portada']['error'] !== UPLOAD_ERR_NO_FILE ) {
            $permitidos = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];

            if( $_FILES['portada']['error'] !== UPLOAD_ERR_OK ) {
                $error = 'Error al recibir la portada.';
            } else {
                $mime = mime_content_type($_FILES['portada']['tmp_name']);
                if( !isset($permitidos[$mime]) ) {
                    $error = 'Formato de imagen no permitido.';
                } else {
                    $nombre = uniqid('libro_') . '.' . $permitidos[$mime];
                    if( !move_uploaded_file($_FILES['portada']['tmp_name'], __DIR__ . '/portadas/' . $nombre) ) {
                        $error = 'No se pudo guardar la portada (revisa permisos de la carpeta).';
                    } else {
                        $ruta = 'portadas/' . $nombre;
                        $portadaNueva = true;
                    }
                }
            }
        }

        if( $error === '' ) {
            $st = mysqli_prepare($conn,
                "UPDATE libro SET titulo = ?, autor = ?, publicacion = ?, contraportada = ?, portada = ?,
                                  cantidad = ?, editorial = ?, pais = ?, categoria = ?
                 WHERE libroID = ?");
            mysqli_stmt_bind_param($st, "sssssisssi",
                $titulo, $autor, $fecha, $contraportada, $ruta, $cantidad, $editorial, $pais, $categoria, $id);
            mysqli_stmt_execute($st);
            mysqli_stmt_close($st);

            // si se cambió la portada, quitamos el archivo anterior.
            if( $portadaNueva ) {
                borrarPortada($conn, $libro['portada'], $id);
            }

            mysqli_close($conn);
            $_SESSION['flash'] = ['tipo' => 'success', 'texto' => 'Libro actualizado.'];
            header('Location: modificar.php');
            exit;
        }

        // si hubo error, volvemos a mostrar lo que el administrador escribió.
        $libro = array_merge($libro, [
            'titulo' => $titulo, 'autor' => $autor, 'editorial' => $editorial, 'pais' => $pais,
            'contraportada' => $contraportada, 'cantidad' => $cantidad, 'categoria' => $categoria,
            'publicacion' => $fecha,
        ]);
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

    <title>Editar libro</title>
</head>
<body>
    <?php include 'header.php'; ?>

    <div class="container py-5">
        <div class="card text-bg-dark border-secondary shadow-lg w-100 p-4 mx-auto" style="max-width: 650px; background-color: rgba(33, 37, 41, 0.85) !important; backdrop-filter: blur(5px); border-radius: 12px;">
            <h2 class="text-white text-center mb-4" style="font-family: 'Fira Code', monospace, sans-serif;">Editar libro</h2>

            <?php if( $error !== '' ): ?>
                <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <form action="editar_libro.php?id=<?php echo (int) $id; ?>" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="libroID" value="<?php echo (int) $id; ?>">

                <div class="mb-3">
                    <label for="titulo" class="form-label text-white fw-bold">Título:</label>
                    <input type="text" class="form-control bg-dark text-white border-secondary" id="titulo" name="titulo" value="<?php echo htmlspecialchars($libro['titulo']); ?>" required>
                </div>

                <div class="mb-3">
                    <label for="autor" class="form-label text-white fw-bold">Autor:</label>
                    <input type="text" class="form-control bg-dark text-white border-secondary" id="autor" name="autor" value="<?php echo htmlspecialchars($libro['autor']); ?>" required>
                </div>

                <div class="mb-3">
                    <label for="editorial" class="form-label text-white fw-bold">Editorial:</label>
                    <input type="text" class="form-control bg-dark text-white border-secondary" id="editorial" name="editorial" value="<?php echo htmlspecialchars($libro['editorial']); ?>" required>
                </div>

                <div class="mb-3">
                    <label for="categoria" class="form-label text-white fw-bold">Categoría:</label>
                    <select class="form-select bg-dark text-white border-secondary" id="categoria" name="categoria" required>
                        <option value="" disabled <?php echo empty($libro['categoria']) ? 'selected' : ''; ?>>Seleccione una categoría</option>
                        <?php foreach( $CATEGORIAS as $cat ): ?>
                            <option value="<?php echo htmlspecialchars($cat); ?>" <?php echo $libro['categoria'] === $cat ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($cat); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="pais" class="form-label text-white fw-bold">País:</label>
                    <input type="text" class="form-control bg-dark text-white border-secondary" id="pais" name="pais" value="<?php echo htmlspecialchars($libro['pais']); ?>" required>
                </div>

                <div class="mb-3">
                    <label for="publicacion" class="form-label text-white fw-bold">Fecha de publicación:</label>
                    <input type="date" class="form-control bg-dark text-white border-secondary" id="publicacion" name="publicacion" value="<?php echo htmlspecialchars($libro['publicacion']); ?>" required>
                </div>

                <div class="mb-3">
                    <label for="cantidad" class="form-label text-white fw-bold">Cantidad disponible:</label>
                    <input type="number" class="form-control bg-dark text-white border-secondary" id="cantidad" name="cantidad" min="0" step="1" value="<?php echo (int) $libro['cantidad']; ?>" required>
                </div>

                <div class="mb-3">
                    <label for="contraportada" class="form-label text-white fw-bold">Contraportada:</label>
                    <textarea class="form-control bg-dark text-white border-secondary" id="contraportada" name="contraportada" rows="5" maxlength="5000"><?php echo htmlspecialchars($libro['contraportada']); ?></textarea>
                </div>

                <div class="mb-4">
                    <label for="portada" class="form-label text-white fw-bold">Portada:</label>
                    <div class="d-flex align-items-center gap-3 mb-2">
                        <img src="<?php echo htmlspecialchars($libro['portada']); ?>" alt="Portada actual" class="rounded" style="width: 60px; height: 80px; object-fit: cover;">
                        <small class="text-secondary">Portada actual. Elige un archivo solo si quieres cambiarla.</small>
                    </div>
                    <input type="file" class="form-control bg-dark text-white border-secondary" id="portada" name="portada" accept="image/*">
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary btn-lg">Guardar cambios</button>
                    <a href="modificar.php" class="btn btn-outline-light">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
