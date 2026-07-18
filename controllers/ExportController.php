<?php
require_once __DIR__ . '/RankingController.php';
require_once __DIR__ . '/../lib/fpdf/fpdf.php';

/**
 * Exporta el ranking de categorías a un archivo PDF
 * Solo incluye el ganador (propuesta con mayor puntaje) por categoría
 * Replica la lógica del sistema original (React)
 */
function exportarRankingPDF()
{
    $ranking = obtenerRankingPorCategoria();

    if (empty($ranking)) {
        echo "No hay datos para exportar";
        exit;
    }

    $pdf = new FPDF();
    $pdf->AddPage();
    $pdf->SetFont('Helvetica', 'B', 12);

    $y = 20;
    $lineHeight = 10;

    foreach ($ranking as $categoria => $propuestas) {
        // Encontrar el ganador de la categoría
        $ganador = $propuestas[0]; // Ya están ordenados por puntaje descendente

        // Acortar categoría si tiene " - Aplica a"
        $textoCategoria = $categoria;
        if (strpos($categoria, ' - Aplica a') !== false) {
            $partes = explode(' - ', $categoria);
            $textoCategoria = trim($partes[0]);
        }

        // Si no es la primera categoría, dejar espacio
        if ($y > 20) {
            $y += $lineHeight;
        }

        // Categoría en negrita
        $pdf->SetFont('Helvetica', 'B', 12);
        $pdf->SetY($y);
        $pdf->SetX(10);
        $pdf->Cell(0, $lineHeight, utf8_decode('Categoría: ' . $textoCategoria), 0, 1);

        // Nombre del ganador
        $pdf->SetFont('Helvetica', '', 11);
        $pdf->SetX(10);
        $nombreCompleto = utf8_decode($ganador['name']);

        // Si el nombre es largo, dividirlo en varias líneas
        if (strlen($ganador['name']) > 80) {
            $pdf->MultiCell(0, $lineHeight, $nombreCompleto, 0, 'L');
            $y = $pdf->GetY();
        } else {
            $pdf->Cell(0, $lineHeight, $nombreCompleto, 0, 1);
            $y += $lineHeight;
        }

        // Puntaje máximo
        $pdf->SetX(10);
        $pdf->Cell(0, $lineHeight, utf8_decode('Puntaje máximo: ' . $ganador['value']), 0, 1);
        $y = $pdf->GetY();

        // Línea separadora
        $pdf->SetDrawColor(200, 200, 200);
        $pdf->Line(10, $y + 2, 200, $y + 2);
        $y += $lineHeight;
    }

    // Descargar el PDF
    $pdf->Output('D', 'puntajes_maximos.pdf');
}