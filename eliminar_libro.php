<?php
    // elimina un libro (solo administrador, solo por POST). Siempre redirige.
    session_start();

    if( empty($_SESSION['admin']) ) {
        http_response_code(403);
        die('Acceso restringido.');
    }

    if( $_SERVER['REQUEST_METHOD'] !== 'POST' ) {
        header('Location: modificar.php');
        exit;
    }

    include 'conexion.php';

    $id = (int) ($_POST['libroID'] ?? 0);

    function avisar($tipo, $texto) {
        $_SESSION['flash'] = ['tipo' => $tipo, 'texto' => $texto];
    }

    $st = mysqli_prepare($conn, "SELECT titulo, portada FROM libro WHERE libroID = ?");
    mysqli_stmt_bind_param($st, "i", $id);
    mysqli_stmt_execute($st);
    $libro = mysqli_fetch_assoc(mysqli_stmt_get_result($st));
    mysqli_stmt_close($st);

    if( !$libro ) {
        avisar('danger', 'El libro no existe.');
    } else {
        // si alguien ya lo compró, no se borra: desaparecería de su historial de compras.
        $st = mysqli_prepare($conn, "SELECT COUNT(*) FROM historial_libro WHERE libroID = ?");
        mysqli_stmt_bind_param($st, "i", $id);
        mysqli_stmt_execute($st);
        mysqli_stmt_bind_result($st, $compras);
        mysqli_stmt_fetch($st);
        mysqli_stmt_close($st);

        if( $compras > 0 ) {
            avisar('warning', '«' . $libro['titulo'] . '» ya aparece en compras de usuarios, por eso no se puede borrar. Si ya no lo vendes, ponle 0 existencias.');
        } else {
            // borramos el libro (también se quita de los carritos por la llave foránea en cascada).
            $st = mysqli_prepare($conn, "DELETE FROM libro WHERE libroID = ?");
            mysqli_stmt_bind_param($st, "i", $id);
            mysqli_stmt_execute($st);
            mysqli_stmt_close($st);

            // borramos el archivo de portada si está en portadas/ y nadie más lo usa.
            $ruta = $libro['portada'];
            if( strpos($ruta, 'portadas/') === 0 && strpos($ruta, '..') === false ) {
                $st = mysqli_prepare($conn, "SELECT COUNT(*) FROM libro WHERE portada = ?");
                mysqli_stmt_bind_param($st, "s", $ruta);
                mysqli_stmt_execute($st);
                mysqli_stmt_bind_result($st, $usos);
                mysqli_stmt_fetch($st);
                mysqli_stmt_close($st);

                if( $usos == 0 && is_file(__DIR__ . '/' . $ruta) ) {
                    @unlink(__DIR__ . '/' . $ruta);
                }
            }

            avisar('success', 'Libro «' . $libro['titulo'] . '» eliminado.');
        }
    }

    mysqli_close($conn);
    header('Location: modificar.php');
    exit;
