<?php 
function dodajOceneSprawdz(&$dziennik, $podanaOcena) {
    if ($podanaOcena < 1 || $podanaOcena > 6) {
        echo "\nPodano nieprawidłową ocenę do dodania: " . $podanaOcena;
    } else {
        $dziennik[] = $podanaOcena;
        echo "\nDodano do dziennika ocenę: " . $podanaOcena;

        $sumaOcen = 0;
        foreach ($dziennik as $ocena) {
            $sumaOcen += $ocena;
        }
        $sredniaOcen = $sumaOcen / count($dziennik);
        echo "  Średnia ocen w dzienniku: " . number_format($sredniaOcen, 2);
    }
}