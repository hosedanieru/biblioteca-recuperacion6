<?php
include "config.php";
include "functions.php";
$libros = getLibros($conn);
$usuarios = getUsuarios($conn);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Biblioteca escolar</title>
</head>
<body>
    <h2>📚 Lista de Libros</h2>
    <ul>
        <?php while($l = $libros->fetch_assoc()): ?>
            <li><?= $l['titulo']." - ".$l['autor']." (".$l['genero'].") - Stock: ".$l['stock'] ?></li>
        <?php endwhile; ?>
    </ul>

    <h2>👩‍🎓 Usuarios registrados</h2>
    <ul>
        <?php while($u = $usuarios->fetch_assoc()): ?>
            <li><?= $u['nombre']." - ".$u['curso'] ?></li>
        <?php endwhile; ?>
    </ul>

    <a href="prestar.php">📖 Registrar préstamo</a><br>
    <a href="devolver.php">✅ Registrar devolución</a><br>
    <a href="reporte.php">📄 Reporte de préstamos vencidos</a><br>
</body>
</html>
