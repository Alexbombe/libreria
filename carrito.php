<?php
    session_start();

    if( !isset($_SESSION['usuario_id']) || !empty($_SESSION['admin']) ) {
        $_SESSION['flash'] = ['tipo' => 'warning', 'texto' => 'Inicia sesión como usuario para ver tu carrito.'];
        header('Location: login.php');
        exit;
    }

    include 'conexion.php';

    $st = mysqli_prepare($conn,
        "SELECT cl.libroID, cl.cantidad, l.titulo, l.autor, l.portada, l.cantidad AS stock
         FROM carrito c
         JOIN carrito_libro cl ON cl.carritoID = c.carritoID
         JOIN libro l ON l.libroID = cl.libroID
         WHERE c.usuarioID = ?
         ORDER BY cl.relacionID");
    mysqli_stmt_bind_param($st, "i", $_SESSION['usuario_id']);
    mysqli_stmt_execute($st);
    $items = mysqli_fetch_all(mysqli_stmt_get_result($st), MYSQLI_ASSOC);
    mysqli_close($conn);

    $totalLibros = array_sum(array_column($items, 'cantidad'));
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="estilo.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <title>Carrito de compras</title>
</head>
<body>
    <?php include 'header.php'; ?>

    <div class="container py-5">
        <div class="card text-bg-dark border-secondary shadow-lg p-4 mx-auto" style="max-width: 950px; background-color: rgba(33, 37, 41, 0.85) !important; border-radius: 12px;">
            <h2 class="text-white text-center mb-4">Carrito de compras</h2>

            <?php if( $items ): ?>
                <?php foreach( $items as $it ): ?>
                    <div class="card text-bg-dark border-secondary mb-3 p-3" style="background-color: rgba(33, 37, 41, 0.6) !important;">
                        <div class="row g-3 align-items-center">
                            <div class="col-auto">
                                <img src="<?php echo htmlspecialchars($it['portada']); ?>" alt="Portada"
                                     class="rounded" style="width: 80px; height: 105px; object-fit: cover;">
                            </div>
                            <div class="col">
                                <h5 class="mb-1"><?php echo htmlspecialchars($it['titulo']); ?></h5>
                                <div class="small"><?php echo htmlspecialchars($it['autor']); ?></div>
                                <div class="small text-secondary">Disponibles: <?php echo (int) $it['stock']; ?></div>
                            </div>
                            <div class="col-12 col-md-auto d-flex gap-2 align-items-center">
                                <!-- modificar cantidad -->
                                <form action="carrito_accion.php" method="post" class="d-flex gap-2">
                                    <input type="hidden" name="accion" value="actualizar">
                                    <input type="hidden" name="libroID" value="<?php echo (int) $it['libroID']; ?>">
                                    <input type="hidden" name="volver" value="carrito.php">
                                    <input type="number" name="cantidad" min="0" max="<?php echo (int) $it['stock']; ?>"
                                           value="<?php echo (int) $it['cantidad']; ?>"
                                           class="form-control bg-dark text-white border-secondary" style="width: 80px;">
                                    <button class="btn btn-outline-light btn-sm">Actualizar</button>
                                </form>
                                <!-- eliminar -->
                                <form action="carrito_accion.php" method="post">
                                    <input type="hidden" name="accion" value="eliminar">
                                    <input type="hidden" name="libroID" value="<?php echo (int) $it['libroID']; ?>">
                                    <input type="hidden" name="volver" value="carrito.php">
                                    <button class="btn btn-outline-danger btn-sm">Eliminar</button>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>

                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-2">
                    <span class="fs-5">Total: <strong><?php echo (int) $totalLibros; ?></strong> libro(s)</span>
                    <div class="d-flex gap-2">
                        <form action="carrito_accion.php" method="post">
                            <input type="hidden" name="accion" value="vaciar">
                            <input type="hidden" name="volver" value="carrito.php">
                            <button class="btn btn-outline-secondary">Vaciar carrito</button>
                        </form>
                        <form action="carrito_accion.php" method="post">
                            <input type="hidden" name="accion" value="finalizar">
                            <button class="btn btn-success">Finalizar compra</button>
                        </form>
                    </div>
                </div>
            <?php else: ?>
                <p class="text-center text-secondary py-3">Tu carrito está vacío.</p>
                <div class="text-center"><a href="catalogo.php" class="btn btn-primary">Ir al catálogo</a></div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
