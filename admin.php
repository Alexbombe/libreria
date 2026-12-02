<?php
    session_start();

    $_SESSION['tabla'] = "administrador";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="estilo.css" rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

    <title>Administrador</title>
</head>
<body>
    <!-- incluimos el encabezado. -->
    <?php include 'header.php'; ?>

    <!-- inicio de sesión -->
    <div class="container p-5 my-5 bg-dark text-white rounded" style="width: 500px;">
        <form action="ingresar.php" method="post">
            <h1>Iniciar sesión como administrador</h1>

            <!-- correo -->
            <div class="mb-3 mt-3">
                <label for="correo" class="form-label">Correo:</label>
                <input type="email" class="form-control" id="correo" placeholder="Ingrese el correo" name="correo">
            </div>

            <!-- contraseña -->
            <div class="mb-3 mt-3">
                <label for="passwd" class="form-label">Contraseña:</label>
                <input type="password" class="form-control" id="passwd" placeholder="Ingrese la contraseña" name="passwd">
            </div>

            <!-- submit -->
            <button type="submit" class="btn btn-primary">Iniciar sesión</button>
        </form>
    </div>

</body>
</html>