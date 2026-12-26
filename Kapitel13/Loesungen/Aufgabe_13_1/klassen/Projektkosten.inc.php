<?php
    class Projektkosten
    {
        public static function berechneKosten($aufwandTage) {
            $kosten = $aufwandTage * KOSTEN_PRO_TAG;
            if($aufwandTage >= ZUSATZKOSTEN_AB_PERSONENTAGE) {
                $kosten = $kosten * (100 + ZUSATZKOSTEN_IN_PROZENT) / 100;
            }
            return $kosten;
        }
    }
?>
