<?php
    session_start();

    if( !isset($_SESSION['usuario_id']) || !empty($_SESSION['admin']) ) {
        $_SESSION['flash'] = ['tipo' => 'warning', 'texto' => 'Inicia sesión como usuario para ver tu historial.'];
        header('Location: login.php');
        exit;
    }

    include 'conexion.php';

    $st = mysqli_prepare($conn,
        "SELECT h.historialID AS compraID, hl.cantidad, h.fecha, l.titulo, l.autor, l.portada
         FROM historial h
         JOIN historial_libro hl ON hl.historialID = h.historialID
         LEFT JOIN libro l ON l.libroID = hl.libroID
         WHERE h.usuarioID = ?
         ORDER BY h.fecha DESC, h.historialID DESC, hl.relacionID");
    mysqli_stmt_bind_param($st, "i", $_SESSION['usuario_id']);
    mysqli_stmt_execute($st);
    $compras = mysqli_fetch_all(mysqli_stmt_get_result($st), MYSQLI_ASSOC);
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
    <title>Historial de compras</title>
</head>
<body>
    <?php include 'header.php'; ?>

    <div class="container py-5">
        <div class="card text-bg-dark border-secondary shadow-lg p-4 mx-auto" style="max-width: 950px; background-color: rgba(33, 37, 41, 0.85) !important; border-radius: 12px;">
            <h2 class="text-white text-center mb-4">Historial de compras</h2>

            <?php if( $compras ): ?>
                <?php foreach( $compras as $c ): ?>
                    <div class="card text-bg-dark border-secondary mb-3 p-3" style="background-color: rgba(33, 37, 41, 0.6) !important;">
                        <div class="d-flex align-items-center">
                            <img src="<?php echo htmlspecialchars($c['portada'] ?? ''); ?>" alt="Portada"
                                 class="me-3 rounded" style="width: 70px; height: 95px; object-fit: cover;">
                            <div class="flex-grow-1">
                                <h5 class="mb-1"><?php echo htmlspecialchars($c['titulo'] ?? 'Libro eliminado'); ?></h5>
                                <div class="small"><?php echo htmlspecialchars($c['autor'] ?? ''); ?></div>
                                <div class="small text-secondary">
                                    Compra #<?php echo (int) $c['compraID']; ?> ·
                                    <?php echo htmlspecialchars(date('d/m/Y H:i', strtotime($c['fecha']))); ?>
                                </div>
                            </div>
                            <span class="badge text-bg-primary ms-2">x<?php echo (int) $c['cantidad']; ?></span>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="text-center text-secondary py-3">Aún no has realizado compras.</p>
                <div class="text-center"><a href="catalogo.php" class="btn btn-primary">Ir al catálogo</a></div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
