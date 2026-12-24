<?php
    //produktFlyerVorlage.php
    require_once("./includes/startTemplate.inc.php");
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
        $smarty->display('produktFlyer.tpl');
    }
    else
    {
        $kurs=$_POST['kurs'];
        $zielwaehrung="Dollar";
        $heute=date('d.m.Y');
        $einleitungstext=mb_convert_encoding("Dies ist ein langer Text mit ö", ENCODING);        
        
        $dollarpreisSeife=euroDollarUmrechnung($zielwaehrung, SEIFE_PREIS, $kurs);
        $dollarpreisZahnpasta=euroDollarUmrechnung($zielwaehrung, ZAHNPASTA_PREIS, $kurs);
        $dollarpreisZahnseide=euroDollarUmrechnung($zielwaehrung, ZAHNSEIDE_PREIS, $kurs);
        $produkt1=mb_convert_encoding("Seife   " . SEIFE_PREIS . " $dollarpreisSeife", ENCODING);
        $produkt2=mb_convert_encoding("Zahnpasta   " . ZAHNPASTA_PREIS . " $dollarpreisZahnpasta", ENCODING);
        $produkt3=mb_convert_encoding("Zahnseide   " . ZAHNSEIDE_PREIS . " $dollarpreisZahnseide", ENCODING);
        $xTextStart=10;

        $pdf=new setasign\Fpdi\Tcpdf\Fpdi();
        $pdf->SetFont('Helvetica', "", 10);
        $pagecount=$pdf->setSourceFile('./pdfVorlagen/produktFlyer.pdf');
        $pdfTemplate=$pdf->ImportPage(1);
        $pdf->addPage();
        $pdf->useTemplate($pdfTemplate);
        $pdf->SetXY($xTextStart, 30);
        $pdf->Cell(16, 3, $heute);

        $pdf->SetXY($xTextStart, 100);
        $pdf->MultiCell(0, 20, $einleitungstext);

        $pdf->SetXY($xTextStart, 110);
        $pdf->Cell(4, 20, $produkt1);

        $pdf->SetXY($xTextStart, 119);
        $pdf->Cell(4, 20, $produkt2);

        $pdf->SetXY($xTextStart, 124);
        $pdf->Cell(4, 20, $produkt3);

        $pdf->Output();
    }
?>