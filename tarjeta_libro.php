<?php
    // tarjeta de un libro. Espera: $row (fila de libro), $puedeComprar y $volver.
?>
<div class="card text-bg-dark border-secondary mb-3 shadow p-3" style="background-color: rgba(33, 37, 41, 0.6) !important; border-radius: 10px;">
    <div class="d-flex flex-column flex-sm-row align-items-center">

        <!-- portada -->
        <div class="flex-shrink-0 me-sm-4 mb-3 mb-sm-0">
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
            <?php if( !empty($row['categoria']) ): ?>
                <p class="mb-1"><span class="badge text-bg-secondary"><?php echo htmlspecialchars($row['categoria']); ?></span></p>
            <?php endif; ?>
            <p class="text-light mb-2">
                <small><strong>Disponibles:</strong> <?php echo (int) $row['cantidad']; ?></small>
            </p>

            <!-- comprar / carrito (solo usuarios con sesión) -->
            <?php if( $puedeComprar ): ?>
                <?php if( (int) $row['cantidad'] > 0 ): ?>
                    <div class="d-flex flex-wrap gap-2 mb-2">
                        <form action="carrito_accion.php" method="post">
                            <input type="hidden" name="accion" value="agregar">
                            <input type="hidden" name="libroID" value="<?php echo (int) $row['libroID']; ?>">
                            <input type="hidden" name="volver" value="<?php echo htmlspecialchars($volver); ?>">
                            <button class="btn btn-outline-primary btn-sm">Añadir al carrito</button>
                        </form>
                        <form action="carrito_accion.php" method="post">
                            <input type="hidden" name="accion" value="comprar">
                            <input type="hidden" name="libroID" value="<?php echo (int) $row['libroID']; ?>">
                            <input type="hidden" name="volver" value="<?php echo htmlspecialchars($volver); ?>">
                            <button class="btn btn-success btn-sm">Comprar</button>
                        </form>
                    </div>
                <?php else: ?>
                    <span class="badge text-bg-danger mb-2">Agotado</span>
                <?php endif; ?>
            <?php endif; ?>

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
