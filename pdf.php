<?php
require('fpdf/fpdf.php');
include 'db_connect.php';

$pdf = new FPDF();
$pdf->AddPage();

$pdf->SetFont('Arial','B',18);
$pdf->Cell(190,10,'Student Registration Report',0,1,'C');

$pdf->Ln(10);

$pdf->SetFont('Arial','B',11);

$pdf->Cell(15,10,'ID',1);
$pdf->Cell(50,10,'Name',1);
$pdf->Cell(60,10,'Email',1);
$pdf->Cell(30,10,'Course',1);
$pdf->Cell(35,10,'Phone',1);

$pdf->Ln();

$pdf->SetFont('Arial','',10);

$result = mysqli_query($conn,"SELECT * FROM students");

while($row = mysqli_fetch_assoc($result))
{
    $pdf->Cell(15,10,$row['id'],1);
    $pdf->Cell(50,10,$row['fullname'],1);
    $pdf->Cell(60,10,$row['email'],1);
    $pdf->Cell(30,10,$row['course'],1);
    $pdf->Cell(35,10,$row['phone'],1);
    $pdf->Ln();
}

$pdf->Output();
?>