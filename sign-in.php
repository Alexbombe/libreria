<?php
    session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="estilo.css" rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

    <title>Registrarse</title>
</head>
<body>
    <!-- incluir el encabezado -->
    <?php include 'header.php'; ?>


    <!-- formulario -->
     <div class="container p-5 my-5 bg-dark text-white rounded" style="width: 500px;">
        <form action="registrar.php" method="post">
            <!-- nombre -->
            <div class="mb-3 mt-3">
                <label for="nombre" class="form-label">Nombre:</label>
                <input type="text" class="form-control" id="nombre" placeholder="Ingrese su nombre" name="nombre">
            </div>

            <!-- correo -->
            <div class="mb-3 mt-3">
                <label for="correo" class="form-label">Correo:</label>
                <input type="email" class="form-control" id="correo" placeholder="Ingrese su correo" name="correo">
            </div>

            <!-- contraseña -->
            <div class="mb-3 mt-3">
                <label for="passwd1" class="form-label">Contraseña:</label>
                <input type="password" class="form-control" id="passwd1" placeholder="Ingrese su contraseña" name="passwd1">
            </div>

            <!-- confirmar contraseña -->
            <div class="mb-3 mt-3">
                <label for="passwd2" class="form-label">Confirmar contraseña:</label>
                <input type="password" class="form-control" id="passwd2" placeholder="Vuelva a ingresar su contraseña" name="passwd2">
            </div>

            <!-- nacimiento -->
            <div class="mb-3 mt-3">
                <label for="nac" class="form-label">Seleccione su fecha de nacimiento:</label>
                <input type="date" class="form-control" id="nac" placeholder="Ingrese su fecha de nacimiento" name="nac">
            </div>

            <!-- tarjeta -->
            <div class="mb-3 mt-3">
                <label for="tarjeta" class="form-label">Tarjeta:</label>
                <input type="text" class="form-control" id="tarjeta" placeholder="Ingrese su tarjeta" name="tarjeta">
            </div>

            <!-- postal -->
            <div class="mb-3 mt-3">
                <label for="postal" class="form-label">Postal:</label>
                <input type="text" class="form-control" id="postal" placeholder="Ingrese su tarjeta" name="postal">
            </div>

            <!-- submit -->
            <button type="submit" class="btn btn-primary">Registrar</button>
        </form>
     </div>
</body>
</html>