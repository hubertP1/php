<?php

//region Zadanie 1
echo "--- Zadanie 1 ---------------------------------------";

$liczbaUczniow = [
    '1A' => 24,
    '2B' => 27,
    '3C' => 22,
];

foreach ($liczbaUczniow as $klasa => $ilosc) {
    echo "\nKlasa: " . $klasa . ", Liczba uczniów: " . $ilosc;
}
//endregion

//region Zadanie 2
echo "\n\n--- Zadanie 2 ---------------------------------------";

$liczbaUczniow = [
    '1A' => 24,
    '2B' => 27,
    '3C' => 22,
];

echo "\nTablica uczniów: ";
print_r($liczbaUczniow);

//region szukanie klsy
$klasaSzukana = "2B";

if (array_key_exists($klasaSzukana, $liczbaUczniow)) {
    echo "\nKlasa " . $klasaSzukana . " znajduje się w tablicy uczniowie,";
} else {
    echo "\nKlasa " . $klasaSzukana . " nie znajduje się w tablicy uczniowie,";
}
//endregion

//region usuwanie klasy
$klasaUsuwana = "3C";

if (array_key_exists($klasaUsuwana, $liczbaUczniow)) {
    echo "\n\nUsuwanie klasy " . $klasaUsuwana . " z tablicy uczniów,";
    unset($liczbaUczniow[$klasaUsuwana]);

    echo "\nTablica uczniów: ";
    print_r($liczbaUczniow);
} else {
    echo "\n\nPodana klasa do usunięcie: " . $klasaUsuwana . "nie znajduje się w tablicy uczniowie,";
}
//endregion

//endregion

//region Zadanie 3
echo "\n\n--- Zadanie 3 ---------------------------------------";

$liczbaUczniow = [
    '1A' => 24,
    '2B' => 27,
    '3C' => 22,
];

echo "\nTablica uczniów: ";
print_r($liczbaUczniow);

//region sortowanie
ksort($liczbaUczniow);
echo "\nPosortowana tablica uczniów wegług kluczy: ";
print_r($liczbaUczniow);
//endregion

//region sumowanie
$sumaUczniow = 0;

foreach ($liczbaUczniow as $klasa => $ilosc) {
    $sumaUczniow += $ilosc;
};

echo "Suma wszystkich uczniów: " . $sumaUczniow;
//endregion

//endregion

//region Zadanie 4
echo "\n\n--- Zadanie 4 ---------------------------------------";

echo "\nTablica uczniów: ";
print_r($liczbaUczniow);

//region szukanie klsy
$klasaSzukana = ["klasa" => "4B", "ilosc" => 20];

if (array_key_exists($klasaSzukana["klasa"], $liczbaUczniow)) {
    echo "\nKlasa " . $klasaSzukana["klasa"] . " znajduje się w tablicy uczniowie,";
} else {
    echo "\nKlasa " . $klasaSzukana["klasa"] . " nie znajduje się w tablicy uczniowie, dopisywanie klasy do tablicy";
    $liczbaUczniow[$klasaSzukana["klasa"]] = $klasaSzukana["ilosc"];

    echo "\nTablica uczniów: ";
    print_r($liczbaUczniow);
};
//endregion

//region sumowanie
$sumaUczniow = 0;

foreach ($liczbaUczniow as $klasa => $ilosc) {
    $sumaUczniow += $ilosc;
};

echo "\nSuma wszystkich uczniów: " . $sumaUczniow;
//endregion

//endregion

?>