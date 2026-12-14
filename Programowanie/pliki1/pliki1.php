<?php
include 'zadanie1.php';
include 'zadanie2.php';
include 'zadanie3.php';
include 'zadanie4.php';

//region Zadanie 1
echo "Zadanie 1 --------------------------------";

$ocena = 5;
for ($i = 0; $i <= 2; $i++) {
    zwiekszOcene($ocena);
}
//endregion

//region Zadanie 2
echo "\n\nZadanie 2 --------------------------------";

$oceny = [2, 3, 4, 1, 5];

echo "\nOceny: ";
foreach ($oceny as $ocena) {
    echo $ocena . ", ";
}

liczOceny($oceny, 3);

//endregion

//region Zadanie 3
echo "\n\nZadanie 3 --------------------------------";

$dziennik = [4, 3];

echo "\nDziennik ocen: ";
foreach ($dziennik as $ocena) {
    echo $ocena . ", ";
}

dodajOcene($dziennik, 5);
dodajOcene($dziennik, 2);
//endregion

//region Zadanie 4
echo "\n\nZadanie 4 --------------------------------";


$dziennik = [4, 3];

echo "\nDziennik ocen: ";
foreach ($dziennik as $ocena) {
    echo $ocena . ", ";
}

dodajOceneSprawdz($dziennik, 5);
dodajOceneSprawdz($dziennik, 0);
dodajOceneSprawdz($dziennik, 8);

//endregion