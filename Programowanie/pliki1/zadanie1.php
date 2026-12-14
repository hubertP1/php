<?php
function zwiekszOcene(&$ocena) {
    if ($ocena + 1 > 6) {
        echo "\nOcena " . $ocena . " nie może być podwyższona.";
    } else {
        $ocena = $ocena + 1;
        echo "\nOcena zwiększona na: " . $ocena;
    }
}