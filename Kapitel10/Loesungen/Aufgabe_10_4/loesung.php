<?php
    //loesung.php
    require_once("./includes/startTemplate.inc.php");
    //tecnickcom/tcpdf require_once ("./klassen/TCPDF/tcpdf.php");
    require_once("./includes/euroDollarUmrechnung.inc.php");
    DEFINE('SEIFE_PREIS', 3);
    DEFINE('ZAHNPASTA_PREIS', 4);
    DEFINE('ZAHNSEIDE_PREIS', 5);
    DEFINE('ENCODING', "UTF-8");
    $PHP_SELF=$_SERVER['PHP_SELF'];
    $REQUEST_METHOD=$_SERVER['REQUEST_METHOD'];
    if ($REQUEST_METHOD!="POST")
    {
        $smarty->assign('PHP_SELF', $PHP_SELF);
        $smarty->display('loesung.tpl');
    }
    else
    {
        $kurs=$_POST['kurs'];
        $zielwaehrung="Dollar";
        $heute=date('d.m.Y');
        $ueberschrift = "Unsere Angebote am " . $heute;
        $einleitungstext = mb_convert_encoding("Dies ist ein schöner Text", ENCODING);
        $dollarpreisSeife=euroDollarUmrechnung($zielwaehrung, SEIFE_PREIS, $kurs);
        $dollarpreisZahnpasta=euroDollarUmrechnung($zielwaehrung, ZAHNPASTA_PREIS, $kurs);
        $dollarpreisZahnseide=euroDollarUmrechnung($zielwaehrung, ZAHNSEIDE_PREIS, $kurs);
        $produkt1="Seife   " . SEIFE_PREIS . " $dollarpreisSeife";
        $produkt2="Zahnpasta   " . ZAHNPASTA_PREIS . " $dollarpreisZahnpasta";
        $produkt3="Zahnseide   " . ZAHNSEIDE_PREIS . " $dollarpreisZahnseide";
        $xTextStart=10;
        
        $pdf=new TCPDF();
        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(false);
        
        // Header
        $pdf->SetFont('Helvetica', 'B', 20);
        $pdf->AddPage();
        $logoImagePath = "./bilder/logo.jpg";
        $pdf->Image($logoImagePath, w: 30 ,palign: 'R');
        $pdf->SetXY($xTextStart, 30);
        $pdf->setTextColor(0, 70, 140);
        $pdf->Cell(16, 3, $ueberschrift);
        
        // Body
        $pdf->SetFont('Helvetica', '', 12);
        $pdf->setTextColor(0, 0, 0);
        $pdf->SetXY($xTextStart, 90);
        $pdf->Cell(0, 20, $einleitungstext);
        
        $pdf->SetFont('Helvetica', 'B', 12);
        $pdf->SetXY($xTextStart, 112);
        $pdf->setTextColor(0, 70, 140);
        $pdf->Cell(80, 8, "Produkt", 1, 0, align: 'C');
        $pdf->Cell(40, 8, "Preis in €", 1, 0, align: 'C');
        $pdf->Cell(40, 8, "Preis in $", 1, 0, align: 'C');
        
        $pdf->SetFont('Helvetica', '', 12);
        $pdf->SetXY($xTextStart, 120);
        $pdf->setTextColor(0, 0, 0);
        $pdf->Cell(80, 8, "Seife", 1, 0, 'L');
        $pdf->Cell(40, 8, number_format(SEIFE_PREIS, 2, ",", "."), 1, 0, 'R');
        $pdf->Cell(40, 8, number_format($dollarpreisSeife, 2, ",", "."), 1, 0, 'R');

        $pdf->SetXY($xTextStart, 128);
        $pdf->Cell(80, 8, "Zahnpasta", 1, 0, 'L');
        $pdf->Cell(40, 8, number_format(ZAHNPASTA_PREIS, 2, ",", "."), 1, 0, 'R');
        $pdf->Cell(40, 8, number_format($dollarpreisZahnpasta, 2, ",", "."), 1, 0, 'R');

        $pdf->SetXY($xTextStart, 136);
        $pdf->Cell(80, 8, "Zahnseide", 1, 0, 'L');
        $pdf->Cell(40, 8, number_format(ZAHNSEIDE_PREIS, 2, ",", "."), 1, 0, 'R');
        $pdf->Cell(40, 8, number_format($dollarpreisZahnseide, 2, ",", "."), 1, 0, 'R');
        
        // Footer
        $datumUndOrt = $heute . ", Bochum";
        $pdf->SetXY($xTextStart, 200);
        $pdf->Cell(16, 3, $datumUndOrt);
        $pdf->SetXY($xTextStart, 210);
        $logoImageSignature = "./bilder/unterschrift.jpg";
        $pdf->Image($logoImageSignature, w:30, palign: 'L');
        

        $pdf->Output();
    }
?>