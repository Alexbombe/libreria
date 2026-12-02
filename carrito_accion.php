<?php
    // procesa las acciones del carrito y de la compra. No imprime HTML: siempre redirige.
    session_start();

    // solo un usuario normal con sesión iniciada puede comprar.
    if( !isset($_SESSION['usuario_id']) || !empty($_SESSION['admin']) ) {
        $_SESSION['flash'] = ['tipo' => 'warning', 'texto' => 'Inicia sesión como usuario para comprar.'];
        header('Location: login.php');
        exit;
    }

    if( $_SERVER['REQUEST_METHOD'] !== 'POST' ) {
        header('Location: catalogo.php');
        exit;
    }

    include 'conexion.php';

    $uid    = (int) $_SESSION['usuario_id'];
    $accion = $_POST['accion'] ?? '';
    $libro  = (int) ($_POST['libroID'] ?? 0);

    // página a la que regresamos (solo archivos locales .php, con query opcional).
    $volver = $_POST['volver'] ?? 'catalogo.php';
    if( !preg_match('/^[a-z_]+\.php(\?[A-Za-z0-9%=&_.+\-]*)?$/', $volver) ) {
        $volver = 'catalogo.php';
    }

    function avisar($tipo, $texto) {
        $_SESSION['flash'] = ['tipo' => $tipo, 'texto' => $texto];
    }

    // devuelve el carritoID del usuario; lo crea si todavía no tiene.
    function carritoDe($conn, $uid) {
        $st = mysqli_prepare($conn, "SELECT carritoID FROM carrito WHERE usuarioID = ?");
        mysqli_stmt_bind_param($st, "i", $uid);
        mysqli_stmt_execute($st);
        mysqli_stmt_bind_result($st, $id);
        $hay = mysqli_stmt_fetch($st);
        mysqli_stmt_close($st);
        if( $hay ) return (int) $id;

        $st = mysqli_prepare($conn, "INSERT INTO carrito (usuarioID) VALUES (?)");
        mysqli_stmt_bind_param($st, "i", $uid);
        mysqli_stmt_execute($st);
        $id = mysqli_insert_id($conn);
        mysqli_stmt_close($st);
        return (int) $id;
    }

    // stock actual de un libro (null si no existe).
    function stock($conn, $libro) {
        $st = mysqli_prepare($conn, "SELECT cantidad FROM libro WHERE libroID = ?");
        mysqli_stmt_bind_param($st, "i", $libro);
        mysqli_stmt_execute($st);
        mysqli_stmt_bind_result($st, $cant);
        $r = mysqli_stmt_fetch($st) ? (int) $cant : null;
        mysqli_stmt_close($st);
        return $r;
    }

    // registra la compra: descuenta inventario y agrega al historial, todo en una transacción.
    // $items = [libroID => cantidad]. Devuelve null si todo salió bien o el mensaje de error.
    function comprar($conn, $uid, $items) {
        mysqli_begin_transaction($conn);
        try {
            // la compra: una fila en historial.
            $h = mysqli_prepare($conn, "INSERT INTO historial (usuarioID) VALUES (?)");
            mysqli_stmt_bind_param($h, "i", $uid);
            mysqli_stmt_execute($h);
            $historialID = mysqli_insert_id($conn);

            foreach( $items as $libroID => $cant ) {
                $up = mysqli_prepare($conn,
                    "UPDATE libro SET cantidad = cantidad - ? WHERE libroID = ? AND cantidad >= ?");
                mysqli_stmt_bind_param($up, "iii", $cant, $libroID, $cant);
                mysqli_stmt_execute($up);

                if( mysqli_stmt_affected_rows($up) !== 1 ) {
                    mysqli_rollback($conn);
                    return 'No hay existencias suficientes de uno de los libros (id ' . $libroID . ').';
                }

                $in = mysqli_prepare($conn,
                    "INSERT INTO historial_libro (historialID, libroID, cantidad) VALUES (?, ?, ?)");
                mysqli_stmt_bind_param($in, "iii", $historialID, $libroID, $cant);
                mysqli_stmt_execute($in);
            }
            mysqli_commit($conn);
            return null;
        } catch( Throwable $e ) {
            mysqli_rollback($conn);
            return 'No se pudo completar la compra.';
        }
    }

    switch( $accion ) {

        case 'agregar':
            $cant  = max(1, (int) ($_POST['cantidad'] ?? 1));
            $existe = stock($conn, $libro);

            if( $existe === null ) {
                avisar('danger', 'El libro no existe.');
            } elseif( $existe < 1 ) {
                avisar('warning', 'Ese libro está agotado.');
            } else {
                // si ya está en el carrito se suma, sin pasar del stock.
                $cid = carritoDe($conn, $uid);
                $st = mysqli_prepare($conn,
                    "INSERT INTO carrito_libro (carritoID, libroID, cantidad) VALUES (?, ?, LEAST(?, ?))
                     ON DUPLICATE KEY UPDATE cantidad = LEAST(cantidad + ?, ?)");
                mysqli_stmt_bind_param($st, "iiiiii", $cid, $libro, $cant, $existe, $cant, $existe);
                mysqli_stmt_execute($st);
                avisar('success', 'Libro añadido al carrito.');
            }
            break;

        case 'actualizar':
            $cant = (int) ($_POST['cantidad'] ?? 0);
            $existe = stock($conn, $libro);
            $cid = carritoDe($conn, $uid);

            if( $cant <= 0 ) {
                $st = mysqli_prepare($conn, "DELETE FROM carrito_libro WHERE carritoID = ? AND libroID = ?");
                mysqli_stmt_bind_param($st, "ii", $cid, $libro);
                mysqli_stmt_execute($st);
                avisar('info', 'Libro eliminado del carrito.');
            } else {
                if( $existe !== null && $cant > $existe ) {
                    $cant = $existe;
                    avisar('warning', "Solo hay $existe ejemplares disponibles; se ajustó la cantidad.");
                } else {
                    avisar('success', 'Carrito actualizado.');
                }
                $st = mysqli_prepare($conn, "UPDATE carrito_libro SET cantidad = ? WHERE carritoID = ? AND libroID = ?");
                mysqli_stmt_bind_param($st, "iii", $cant, $cid, $libro);
                mysqli_stmt_execute($st);
            }
            break;

        case 'eliminar':
            $st = mysqli_prepare($conn, "DELETE FROM carrito_libro WHERE carritoID = ? AND libroID = ?");
            $cid = carritoDe($conn, $uid);
            mysqli_stmt_bind_param($st, "ii", $cid, $libro);
            mysqli_stmt_execute($st);
            avisar('info', 'Libro eliminado del carrito.');
            break;

        case 'vaciar':
            $st = mysqli_prepare($conn, "DELETE FROM carrito_libro WHERE carritoID = ?");
            $cid = carritoDe($conn, $uid);
            mysqli_stmt_bind_param($st, "i", $cid);
            mysqli_stmt_execute($st);
            avisar('info', 'Carrito vaciado.');
            break;

        case 'comprar':
            // compra directa de un ejemplar desde el catálogo.
            $error = comprar($conn, $uid, [$libro => 1]);
            if( $error ) {
                avisar('danger', $error);
            } else {
                avisar('success', '¡Compra realizada! La puedes ver en tu historial.');
            }
            break;

        case 'finalizar':
            // compra de todo el carrito.
            $cid = carritoDe($conn, $uid);
            $st = mysqli_prepare($conn, "SELECT libroID, cantidad FROM carrito_libro WHERE carritoID = ?");
            mysqli_stmt_bind_param($st, "i", $cid);
            mysqli_stmt_execute($st);
            $rs = mysqli_stmt_get_result($st);

            $items = [];
            while( $r = mysqli_fetch_assoc($rs) ) {
                $items[(int) $r['libroID']] = (int) $r['cantidad'];
            }

            if( !$items ) {
                avisar('warning', 'Tu carrito está vacío.');
                break;
            }

            $error = comprar($conn, $uid, $items);
            if( $error ) {
                avisar('danger', $error);
            } else {
                $st = mysqli_prepare($conn, "DELETE FROM carrito_libro WHERE carritoID = ?");
                mysqli_stmt_bind_param($st, "i", $cid);
                mysqli_stmt_execute($st);
                avisar('success', '¡Compra realizada! La puedes ver en tu historial.');
                $volver = 'historial.php';
            }
            break;
    }

    mysqli_close($conn);
    header('Location: ' . $volver);
    exit;
