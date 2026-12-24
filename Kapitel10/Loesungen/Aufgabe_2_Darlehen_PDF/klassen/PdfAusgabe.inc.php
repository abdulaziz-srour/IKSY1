<?php
    class PdfAusgabe 
    {
        public static function gibTextAus($ueberschrift, $ausgabeText) 
        {
            $pdf = new TCPDF();
            $pdf->setPrintHeader(false);
            $pdf->setPrintFooter(false);
            $pdf->AddPage();
            
            $pdf->SetFont('Helvetica', 'B', 14);
            $pdf->SetXY(10, 30);
            $pdf->Cell(0, 8, $ueberschrift);
            
            $pdf->SetFont('Helvetica', "", 10);
            $pdf->SetXY(10, 45);
            $pdf->MultiCell(0, 6, $ausgabeText, 0, 'L');
            
            $pdf->Output();
        }
    }
?>