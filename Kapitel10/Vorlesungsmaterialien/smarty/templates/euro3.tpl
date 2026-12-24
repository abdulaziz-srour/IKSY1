<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title> Euro-Dollar Umrechnung Teil</title>
    <link rel="stylesheet" href="formular.css" type="text/css">
    <script type='text/javascript'
            src="./javascript/feldkontrolle.js">
    </script>
    {literal}
        <script type='text/javascript'>
            function teste()
            {
                if(istKeineZahl(document.euro.betrag, "Der Betrag ist keine Zahl!"))
                {
                    return false;
                }
                if(istKeineZahl(document.euro.kurs, "Der Kurs ist keine Zahl!"))
                {
                    return false;
                }
                return true;
            }
        </script>
    {/literal}
</head>
<body>
    {if (isset($PHP_SELF))}
        <form name='euro' action='{$PHP_SELF}' method='post'>
            <label for="i_kurs">Kurs</label>
            <input type="number" name="kurs" id="i_kurs" size=12 step="any"><br>
            <label for="i_zielwaehrung">Zielwährung</label>
            <input type="text" name="zielwaehrung" id="i_zielwaehrung" size=12><br>
            <label for="i_betrag">Betrag</label>
            <input type="number" name="betrag" id="i_betrag" size=12 step="0.01"><br>
            <input type="submit" name="Button1" onClick="return(teste())" value="Abschicken">
        </form>
    {else}
        {if (isset($waehrungFehler))}
            Sie haben eine falsche Währung eingegeben!
        {else}
            Der Eingabebetrag {$betrag} entspricht {$umrechnungsBetrag} {$zielwaehrung}.
        {/if}
    {/if}
</body>
</html>