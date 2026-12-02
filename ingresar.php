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

    <title>Bienvenido</title>
</head>
<body>
    <!-- incluimos el encabezado. -->
    <?php include 'header.php'; ?>

    <?php
        $_SESSION['admin'] = false;

        // depende de dónde se ingrese (usuario normal, administrador) la tabla a consultar va a ser diferente.
        $tabla = $_SESSION['tabla'];

        // abrimos la conexión.
        $conn = mysqli_connect("db", "usuario", "2004+Aa2004", "libreria");

        if( mysqli_connect_errno() ) {
            echo "Failed to connect to MySQL: " . mysqli_connect_errno();
        }

        // obtenemos la variables de inicio de sesión.
        $correo = mysqli_real_escape_string($conn, $_POST["correo"]);
        $passwd = mysqli_real_escape_string($conn, $_POST["passwd"]);

        // construimos el query.
        $sql = "SELECT * FROM `$tabla` WHERE correo = '$correo';";

        // obtenemos el resultado.
        $resultado = mysqli_query($conn, $sql);

        // comprobamos si existe la cuenta.
        if( $row = mysqli_fetch_array($resultado) ) {
            // obtenemos la contraseña encriptada.
            $et = $row["passwd"];

            // comprobamos si la contraseña corresponde a ese usuario.
            if( password_verify($passwd, $et) ) {

                // registramos las variables en la sesión.
                $_SESSION['usuario_id'] = $row['usuarioID'];
                $_SESSION['nombre'] = $row['nombre'];

                if("administrador" == $tabla) {
                    $_SESSION['admin'] = true;
                }

                echo 'Bienvenido';
            }
        } else {
            echo 'No existe el usuario';
        }
        
        // cerramos la conexión.
        mysqli_close($conn);
    ?>
</body>
</html>