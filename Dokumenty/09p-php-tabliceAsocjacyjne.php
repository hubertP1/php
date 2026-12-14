<?php
// PHP: Tablice asocjacyjne, operacje na tablicach


// #region Przykład 1: foreach z kluczami
// Tablica asocjacyjna: imiona uczniów jako klucze, oceny jako wartości
$ocenyUcznia = ['Anna' => 5, 'Jan' => 3];

// foreach pobiera klucz (imię) i wartość (ocenę) w każdym obrocie
foreach ($ocenyUcznia as $imieUcznia => $ocena) {
	// Kropka łączy tekst z wartością, <br /> tworzy nową linię w HTML
	echo "$imieUcznia: $ocena<br />";
}
// Oczekiwany wynik:
// Anna: 5
// Jan: 3
// #endregion


// #region Przykład 2: array_keys i array_values
// Tablica asocjacyjna: nazwa przedmiotu jako klucz, liczba godzin jako wartość
$godzinyPrzedmiotow = ['matematyka' => 4, 'polski' => 3, 'historia' => 2];

// array_keys zwraca listę kluczy
$przedmioty = array_keys($godzinyPrzedmiotow);
// implode skleja elementy tablicy w tekst oddzielony przecinkami
echo implode(', ', $przedmioty) . '<br />';

// array_values zwraca listę wartości
$godziny = array_values($godzinyPrzedmiotow);
echo implode(', ', $godziny) . '<br />';
// Oczekiwany wynik:
// matematyka, polski, historia
// 4, 3, 2
// #endregion


// #region Przykład 3: array_key_exists
// Tablica asocjacyjna: imiona uczniów jako klucze, oceny jako wartości
$ocenyUcznia = ['Anna' => 5, 'Jan' => 3];

// Zwraca true, gdy klucz 'Jan' istnieje w tablicy
$czyJanJest = array_key_exists('Jan', $ocenyUcznia);
echo 'Jan jest w tablicy: ' . ($czyJanJest ? 'tak' : 'nie') . '<br />';

// Zwraca false, bo klucza 'Olek' nie ma w tablicy
$czyOlekJest = array_key_exists('Olek', $ocenyUcznia);
echo 'Olek jest w tablicy: ' . ($czyOlekJest ? 'tak' : 'nie') . '<br />';
// Oczekiwany wynik:
// Jan jest w tablicy: tak
// Olek jest w tablicy: nie
// #endregion


// #region Przykład 4: unset
// Tablica asocjacyjna: imiona uczniów jako klucze, oceny jako wartości
$ocenyUcznia = ['Anna' => 5, 'Jan' => 3, 'Kasia' => 4];

// unset usuwa klucz 'Jan' razem z jego wartością
unset($ocenyUcznia['Jan']);

// count zwraca liczbę elementów po usunięciu
echo 'Liczba uczniów: ' . count($ocenyUcznia) . '<br />';
echo 'Pozostali: ' . implode(', ', array_keys($ocenyUcznia)) . '<br />';
// Oczekiwany wynik:
// Liczba uczniów: 2
// Pozostali: Anna, Kasia
// #endregion


// #region Przykład 5: sortowanie po kluczach
// Tablica asocjacyjna: imiona uczniów jako klucze, oceny jako wartości
$ocenyUcznia = ['Kasia' => 4, 'Anna' => 5, 'Jan' => 3];

// ksort sortuje klucze alfabetycznie, wartości idą za kluczami
ksort($ocenyUcznia);

foreach ($ocenyUcznia as $imieUcznia => $ocena) {
	echo "$imieUcznia: $ocena<br />";
}
// Oczekiwany wynik:
// Anna: 5
// Jan: 3
// Kasia: 4
// #endregion


// #region Przykład 6: Oceny klasy i brakujący klucz
// Tablica asocjacyjna: imiona uczniów jako klucze, oceny jako wartości
$ocenyKlasy = ['Anna' => 5, 'Jan' => 3, 'Kasia' => 4];

// Liczba uczniów w klasie
echo 'Uczniów: ' . count($ocenyKlasy) . '<br />';

// foreach z kluczami: wypisuje każdego ucznia i jego ocenę
foreach ($ocenyKlasy as $imieUcznia => $ocena) {
	echo "$imieUcznia ma ocenę $ocena<br />";
}

// Lista samych imion uczniów
echo 'Imiona: ' . implode(', ', array_keys($ocenyKlasy)) . '<br />';
// Oczekiwany wynik:
// Uczniów: 3
// Anna ma ocenę 5
// Jan ma ocenę 3
// Kasia ma ocenę 4
// Imiona: Anna, Jan, Kasia


// Błąd: klucz 0 nie istnieje, bo klucze są tekstowe
// Oczekiwany objaw: Warning: Undefined array key 0
// echo 'Pierwsza ocena: ' . $ocenyKlasy[0] . '<br />';
// #endregion


// #region Przykład 7: Usuwanie ucznia z klasy
// Tablica asocjacyjna: imiona uczniów jako klucze, oceny jako wartości
$ocenyKlasy = ['Anna' => 5, 'Jan' => 3, 'Kasia' => 4];

// Sprawdzenie, czy uczeń jest w klasie przed usunięciem
if (array_key_exists('Jan', $ocenyKlasy)) {
	// unset usuwa cały wpis Jan => 3
	unset($ocenyKlasy['Jan']);
}

// Po usunięciu klucz nie istnieje, więc wynik to 'nie'
echo 'Jan w klasie: ' . (array_key_exists('Jan', $ocenyKlasy) ? 'tak' : 'nie') . '<br />';
echo 'Uczniów: ' . count($ocenyKlasy) . '<br />';
// Oczekiwany wynik:
// Jan w klasie: nie


// Błąd: przypisanie null nie usuwa klucza z tablicy
// $ocenyKlasy['Jan'] = null;
// Oczekiwany wynik: Jan w klasie: tak, Uczniów: 3
// #endregion


// #region Przykład 8: Sortowanie ocen po imionach
// Tablica asocjacyjna: imiona uczniów jako klucze, oceny jako wartości
$ocenyKlasy = ['Kasia' => 4, 'Anna' => 5, 'Jan' => 3];

// ksort sortuje po kluczach rosnąco (alfabetycznie)
ksort($ocenyKlasy);
echo 'Rosnąco: ' . implode(', ', array_keys($ocenyKlasy)) . '<br />';

// krsort sortuje po kluczach malejąco
krsort($ocenyKlasy);
echo 'Malejąco: ' . implode(', ', array_keys($ocenyKlasy)) . '<br />';
// Oczekiwany wynik:
// Rosnąco: Anna, Jan, Kasia
// Malejąco: Kasia, Jan, Anna
// #endregion


// #region Zadanie 1: rozgrzewka
// Tablica asocjacyjna: nazwy klas jako klucze, liczba uczniów jako wartości
$liczbaUczniow = ['1A' => 24, '2B' => 27, '3C' => 22];

// array_keys zwraca nazwy klas, implode skleja je w tekst
echo implode(', ', array_keys($liczbaUczniow)) . '<br />';
// Oczekiwany wynik:
// 1A, 2B, 3C
// #endregion


// #region Zadanie 2: praktyka
// Tablica asocjacyjna: nazwy klas jako klucze, liczba uczniów jako wartości
$liczbaUczniow = ['1A' => 24, '2B' => 27, '3C' => 22];

// Sprawdzenie istnienia klucza
echo 'Klasa 2B istnieje: ' . (array_key_exists('2B', $liczbaUczniow) ? 'tak' : 'nie') . '<br />';

// Usunięcie klasy 3C
unset($liczbaUczniow['3C']);
echo 'Liczba klas: ' . count($liczbaUczniow) . '<br />';
// Oczekiwany wynik:
// Klasa 2B istnieje: tak
// Liczba klas: 2
// #endregion


// #region Zadanie 3: wyzwanie
// Tablica asocjacyjna: nazwy klas jako klucze, liczba uczniów jako wartości
$liczbaUczniow = ['1A' => 24, '3C' => 22, '2B' => 27];

// ksort sortuje klasy po nazwie rosnąco
ksort($liczbaUczniow);

// Suma uczniów liczona w pętli foreach
$sumaUczniow = 0;
foreach ($liczbaUczniow as $nazwaKlasy => $liczba) {
	echo "$nazwaKlasy: $liczba<br />";
	$sumaUczniow += $liczba;
}
echo "Suma: $sumaUczniow<br />";
// Oczekiwany wynik:
// 1A: 24
// 2B: 27
// 3C: 22
// Suma: 73
// #endregion
