<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
            $camerieri = ["Mario", "Luigi", "Peach", "Toad", "Yoshi"];

            $nome = $_POST['nome'];
            $cognome = $_POST['cognome'];
            $tavolo = $_POST['nTavolo'];
            $Orario = $_POST['orario'];
            $evNote = $_POST['evNote'];
            $menu = isset($_POST['menu']) ? $_POST['menu'] : array();
            $parcheggio = $_POST['parcheggio'];

            $prezzo = 0;

            if (in_array('antipasto', $menu))   $prezzo += 5;
            if (in_array('primo', $menu))       $prezzo += 6;
            if (in_array('secondo', $menu))     $prezzo += 7;

            if (in_array('primo', $menu) && (in_array('secondo', $menu))) $prezzo -= calcolaSconto($prezzo, 0.1);
            if (in_array('antipasto', $menu) && in_array('primo', $menu) && (in_array('secondo', $menu))) $prezzo -= calcolaSconto($prezzo, 0.15);

            if (in_array('parcheggioCustodito', $parcheggio))  $prezzo += 5;
            else if (in_array('parcheggioNonCustodito', $parcheggio))  $prezzo += 3;


            function calcolaSconto($prezzo, $nSconto) {
                return $prezzo * $nSconto;
            }

            function assegnaCameriere($camerieri) {
                $indice = array_rand($camerieri);
                return $camerieri[$indice];
            }
    ?>
</body>
</html>