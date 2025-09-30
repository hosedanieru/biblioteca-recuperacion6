<?php
function getLibros($conn) {
    return $conn->query("SELECT * FROM libros");
}

function getUsuarios($conn) {
    return $conn->query("SELECT * FROM usuarios");
}

function registrarPrestamo($conn, $libro_id, $usuario_id, $fecha_prestamo, $fecha_devolucion) {
    $sql = "INSERT INTO prestamos (libro_id, usuario_id, fecha_prestamo, fecha_devolucion) 
            VALUES ($libro_id, $usuario_id, '$fecha_prestamo', '$fecha_devolucion')";
    return $conn->query($sql);
}

function devolverLibro($conn, $prestamo_id) {
    $sql = "UPDATE prestamos SET devuelto = 1 WHERE id = $prestamo_id";
    return $conn->query($sql);
}
?>
