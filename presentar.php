<?php
include "config.php";
include "functions.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $libro_id = $_POST['libro'];
    $usuario_id = $_POST['usuario'];
    $fecha_prestamo = $_POST['fecha_prestamo'];
    $fecha_devolucion = $_POST['fecha_devolucion'];

    registrarPrestamo($conn, $libro_id, $usuario_id, $fecha_prestamo, $fecha_devolucion);
    echo "✅ Préstamo registrado<br><a href='index.php'>Volver</a>";
}
?>
<!DOCTYPE html>
<html>
<head><title>Registrar préstamo</title></head>
<body>
    <h2>Registrar préstamo</h2>
    <form method="POST">
        <label>Libro:</label>
        <select name="libro">
            <?php $libros = getLibros($conn); while($l=$libros->fetch_assoc()): ?>
                <option value="<?= $l['id'] ?>"><?= $l['titulo'] ?></option>
            <?php endwhile; ?>
        </select><br><br>

        <label>Usuario:</label>
        <select name="usuario">
            <?php $usuarios = getUsuarios($conn); while($u=$usuarios->fetch_assoc()): ?>
                <option value="<?= $u['id'] ?>"><?= $u['nombre'] ?></option>
            <?php endwhile; ?>
        </select><br><br>

        <label>Fecha préstamo:</label>
        <input type="date" name="fecha_prestamo" required><br><br>

        <label>Fecha devolución:</label>
        <input type="date" name="fecha_devolucion" required><br><br>

        <button type="submit">Registrar</button>
    </form>
</body>
</html>
