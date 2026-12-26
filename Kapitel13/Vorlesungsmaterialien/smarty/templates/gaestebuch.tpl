<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Gästebuch</title>
    <link rel="stylesheet" href="formular.css" type="text/css">
</head>
<body>
    <form name='gaestebuch' id='gaestebuch' method="POST" action="{$PHP_SELF}">
        <label for="i_name">Name</label>
        <input type="text" name="name" id="i_name" size=12><br>
        <label for="i_eintrag">Eintrag</label>
        <textarea name="eintrag" id="i_eintrag" cols="50" rows="10"></textarea><br>
        <input type='submit' value='Eintragen'>
    </form>
    {if (isset ( $keinResultat))}
        <br>
        Noch kein Eintrag im Gästebuch!
    {else}
        <table id='ausgabeTabelle'>
            {foreach key=name  item=eintrag from=$gaestebuchEintragHash}
                <tr>
                    <td>
                        {$name}
                    </td>
                    <td>
                        {$eintrag}
                    </td>
                </tr>
            {/foreach}
        </table>
    {/if}
</body>
</html>