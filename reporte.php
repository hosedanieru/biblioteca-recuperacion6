<?php
include "config.php";
require "fpdf/fpdf.php";

$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial','B',14);
$pdf->Cell(0,10,"Préstamos Vencidos",0,1,'C');

$hoy = date('Y-m-d');
$sql = "SELECT u.nombre, l.titulo, p.fecha_devolucion 
        FROM prestamos p
        JOIN usuarios u ON p.usuario_id=u.id
        JOIN libros l ON p.libro_id=l.id
        WHERE p.devuelto=0 AND p.fecha_devolucion < '$hoy'";
$res = $conn->query($sql);

$pdf->SetFont('Arial','',12);
while($row=$res->fetch_assoc()){
    $pdf->Cell(0,10,$row['nombre']." - ".$row['titulo']." (Vencido: ".$row['fecha_devolucion'].")",0,1);
}

$pdf->Output();
?>
