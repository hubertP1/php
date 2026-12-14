<?php
function liczOceny($oceny, $wiekszeNiz) {
    $ilosc = 0;
    foreach ($oceny as $ocena) {
        if ($ocena > $wiekszeNiz) {
            $ilosc += 1;
        }
    }
    echo "\nIlość ocen większych niż " . $wiekszeNiz . ": " . $ilosc;

}