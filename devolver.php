<?php
include "config.php";
include "functions.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $prestamo_id = $_POST['prestamo'];
    devolverLibro($conn, $prestamo_id);
    echo "✅ Libro devuelto<br><a href='index.php'>Volver</a>";
}
?>
<!DOCTYPE html>
<html>
<head><title>Devolver libro</title></head>
<body>
    <h2>Registrar devolución</h2>
    <form method="POST">
        <label>Selecciona préstamo:</label>
        <select name="prestamo">
            <?php 
            $sql = "SELECT p.id, l.titulo, u.nombre 
                    FROM prestamos p 
                    JOIN libros l ON p.libro_id=l.id 
                    JOIN usuarios u ON p.usuario_id=u.id
                    WHERE p.devuelto=0";
            $res = $conn->query($sql);
            while($p=$res->fetch_assoc()): ?>
                <option value="<?= $p['id'] ?>"><?= $p['titulo']." - ".$p['nombre'] ?></option>
            <?php endwhile; ?>
        </select><br><br>
        <button type="submit">Devolver</button>
    </form>
</body>
</html>
