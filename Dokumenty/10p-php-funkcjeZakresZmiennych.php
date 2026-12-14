<?php
// PHP: Funkcje

// Przyklad: Definicja i wywolanie funkcji

// Funkcja grupuje kod pod nazwa, ktora mozna wielokrotnie wywolac
function powitajUcznia($imie) {
	// Zwraca tekst powitania z nowa linia HTML
	return "Witaj, " . $imie . "!<br />";
}

// Wywolanie funkcji z argumentem
echo powitajUcznia("Anna");  // Wynik: Witaj, Anna!
echo powitajUcznia("Jan");   // Wynik: Witaj, Jan!


// Przyklad: Parametry, argumenty i wartosci domyslne

// Parametr $cena ma wartosc domyslna 10
function podajCene($nazwa, $cena = 10) {
	// Zwraca opis produktu z cena
	return $nazwa . ": " . $cena . " zl<br />";
}

// Wywolanie bez drugiego argumentu - uzyta wartosc domyslna
echo podajCene("Zeszyt");      // Wynik: Zeszyt: 10 zl
// Wywolanie z dwoma argumentami - cena zostaje nadpisana
echo podajCene("Linijka", 3);  // Wynik: Linijka: 3 zl


// Przyklad: Instrukcja return

// Funkcja zwraca srednia trzech ocen
function obliczSrednia($ocena_1, $ocena_2, $ocena_3) {
	// Wynik jest zwracany do miejsca wywolania
	return ($ocena_1 + $ocena_2 + $ocena_3) / 3;
}

// Zapisanie zwroconej wartosci w zmiennej
$srednia_ucznia = obliczSrednia(4, 5, 3);
echo "Srednia: " . $srednia_ucznia . "<br />";  // Wynik: Srednia: 4


// Przyklad: Zakres zmiennych w funkcji

// Zmienna globalna dostepna poza funkcja
$liczba_lekcji = 30;

function pokazLiczbeLekcji() {
	// Zmienna lokalna o tej samej nazwie, ale innym zakresie
	$liczba_lekcji = 5;
	echo "Lokalna: " . $liczba_lekcji . "<br />";  // Wynik: Lokalna: 5
}

pokazLiczbeLekcji();
// Zmienna globalna nie zostala zmieniona
echo "Globalna: " . $liczba_lekcji . "<br />";  // Wynik: Globalna: 30


// Przyklad: Koszt lekcji z parametrami i return

// Funkcja liczy koszt lekcji dodatkowej dla klasy
function obliczKosztLekcji($liczba_godzin, $stawka = 50) {
	// Wynik to iloczyn godzin i stawki
	return $liczba_godzin * $stawka;
}

// Wywolanie ze stawka domyslna
echo "Koszt 2 godzin: " . obliczKosztLekcji(2) . " zl<br />";     // Wynik: 100 zl
// Wywolanie z podana stawka
echo "Koszt 4 godzin: " . obliczKosztLekcji(4, 40) . " zl<br />"; // Wynik: 160 zl


// Przyklad: Zmiana zmiennej globalnej w funkcji

// Zmienna globalna z liczba uczniow w klasie
$liczba_uczniow_w_klasie = 24;

function dodajUcznia() {
	// Slowo global udostepnia zmienna globalna w funkcji
	global $liczba_uczniow_w_klasie;
	$liczba_uczniow_w_klasie = $liczba_uczniow_w_klasie + 1;
}

dodajUcznia();
echo "Uczniow w klasie: " . $liczba_uczniow_w_klasie . "<br />";  // Wynik: 25


// Blad: brak slowa global - funkcja tworzy zmienna lokalna
$liczba_uczniow_w_klasie = 24;

function dodajUczniaBledna() {
	// Brak slowa global - zmienna lokalna
	$liczba_uczniow_w_klasie = $liczba_uczniow_w_klasie + 1;
}

dodajUczniaBledna();
echo "Uczniow w klasie: " . $liczba_uczniow_w_klasie . "<br />";  // Wynik: 24


// Przyklad: Rekurencja, funkcje wbudowane i anonimowe

// Rekurencja: funkcja wywoluje sama siebie dla mniejszej liczby
function silnia($n) {
	// Przypadek bazowy zatrzymuje rekurencje
	if ($n <= 1) {
		return 1;
	}
	return $n * silnia($n - 1);
}

echo "Silnia z 5: " . silnia(5) . "<br />";  // Wynik: Silnia z 5: 120

$oceny_klasy = [4, 5, 3, 6];

// Funkcje wbudowane liczace elementy i sume
echo "Liczba ocen: " . count($oceny_klasy) . "<br />";      // Wynik: 4
echo "Suma ocen: " . array_sum($oceny_klasy) . "<br />";    // Wynik: 18

// Funkcja anonimowa podwaja kazda ocene
$podwojone = array_map(function ($ocena) {
	return $ocena * 2;
}, $oceny_klasy);
echo "Podwojone: " . implode(", ", $podwojone) . "<br />";  // Wynik: 8, 10, 6, 12


// Blad: dodawanie zamiast mnozenia w rekurencji
function silniaBledna($n) {
	if ($n <= 1) {
		return 1;
	}
	return $n + silniaBledna($n - 1);
}

// Wynik jest bledny: 15 zamiast 120
echo "Silnia z 5: " . silniaBledna(5) . "<br />";  // Wynik: Silnia z 5: 15
