<?php
    // conexión compartida a la base de datos.
    $conn = mysqli_connect("db", "usuario", "2004+Aa2004", "libreria");

    if( mysqli_connect_errno() ) {
        die("Failed to connect to MySQL: " . mysqli_connect_error());
    }

    mysqli_set_charset($conn, "utf8mb4");
