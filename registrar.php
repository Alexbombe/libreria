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
    <title>Registrar usuario</title>
</head>
<body>
    <!-- incluimos el encabezado. -->
    <?php include 'header.php'; ?>

    <?php
        // abrimos la conexión.
        $conn = mysqli_connect("db", "usuario", "2004+Aa2004", "libreria");

        if( mysqli_connect_errno() ) {
            echo "Failed to connect to MySQL: " . mysqli_connect_errno();
        }

        // obtenemos las variables del formulario.
        $nombre     = mysqli_real_escape_string($conn, $_POST["nombre"]);
        $correo     = mysqli_real_escape_string($conn, $_POST["correo"]);
        $passwd1    = mysqli_real_escape_string($conn, $_POST["passwd1"]);
        $passwd2    = mysqli_real_escape_string($conn, $_POST["passwd2"]);
        $tarjeta    = mysqli_real_escape_string($conn, $_POST["tarjeta"]);
        $postal     = mysqli_real_escape_string($conn, $_POST["postal"]);

        // obtenemos la fecha de nacimiento.
        $nac = $_POST['nac'];

        // desglosamos la fecha de nacimiento.
        $anio = date('Y', strtotime($nac));
        $mes  = date('m', strtotime($nac));
        $dia  = date('d', strtotime($nac));

        // reconstruimos la fecha.
        $fecha = "$anio-$mes-$dia";

        // comprobamos que las dos contraseñas sean iguales.
        if($passwd1 == $passwd2) {

            // encriptamos la contraseña.
            $et = password_hash($passwd1, PASSWORD_DEFAULT);

            // construimos el INSERT.
            $sql = "INSERT INTO usuario(nombre, correo, passwd, nac, tarjeta, postal)
                        VALUES('$nombre', '$correo', '$et', '$fecha', '$tarjeta', '$postal');";

            // realizamos el INSERT en la BD.
            if( !mysqli_query($conn, $sql) ) {
                die( 'Error: ' . mysqli_error($conn) );

                // anótamos las variables en la sesión.
                $_SESSION['usuario_id'] = mysqli_insert_id($conn);
                $_SESSION['nombre'] = $nombre;
            } else {
                echo '
                    <div class="container d-flex justify-content-center align-items-center py-5" style="min-height: calc(100vh - 90px);">
                        <div class="card text-bg-dark border-secondary shadow-lg w-100 p-4" style="max-width: 650px; background-color: rgba(33, 37, 41, 0.85) !important; backdrop-filter: blur(5px); border-radius: 12px;">
                            <h1 class="text-white text-center">¡Usuario registrado!</h1>
                            <a href=
                        </div>
                    </div>
                ';
            }
        } else {
            echo "Las contraseñas no coinciden.";
        }

        mysqli_close($conn);
    ?>
</body>
</html>