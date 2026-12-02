<?php
    session_start();

    // el login se procesa ANTES de imprimir HTML, así el header ya ve la sesión.
    $_SESSION['admin'] = false;
    $mensaje = '';

    // depende de dónde se ingrese (usuario normal, administrador) la tabla a consultar es diferente.
    $tabla = $_SESSION['tabla'] ?? 'usuario';
    if( !in_array($tabla, ['usuario', 'administrador'], true) ) {
        $tabla = 'usuario';
    }

    include 'conexion.php';

    $correo = $_POST['correo'] ?? '';
    $passwd = $_POST['passwd'] ?? '';

    $stmt = mysqli_prepare($conn, "SELECT * FROM `$tabla` WHERE correo = ?");
    mysqli_stmt_bind_param($stmt, "s", $correo);
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);

    if( $row = mysqli_fetch_assoc($resultado) ) {
        if( password_verify($passwd, $row['passwd']) ) {
            session_regenerate_id(true);

            $_SESSION['usuario_id'] = $row['usuarioID'];
            $_SESSION['nombre']     = $row['nombre'];
            $_SESSION['admin']      = ($tabla === 'administrador');

            mysqli_close($conn);

            // sesión iniciada: vamos a la página principal.
            header('Location: index.php');
            exit;
        }
        $mensaje = 'Contraseña incorrecta.';
    } else {
        $mensaje = 'No existe el usuario.';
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

    <title>Iniciar sesión</title>
</head>
<body>
    <?php include 'header.php'; ?>

    <div class="container py-5 d-flex justify-content-center">
        <div class="card text-bg-dark border-secondary p-4 text-center w-100" style="max-width: 500px;">
            <h2 class="text-white"><?php echo htmlspecialchars($mensaje); ?></h2>
            <a href="<?php echo $tabla === 'administrador' ? 'admin.php' : 'login.php'; ?>" class="btn btn-primary mt-3">Intentar de nuevo</a>
        </div>
    </div>
</body>
</html>
