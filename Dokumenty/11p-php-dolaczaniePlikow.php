<?php
// PHP: Instrukcje dolaczania plikow - sposoby przekazywania argumentow

// Przyklad nr 1: include i require (dolaczenie pliku z kodem)
// Dolaczony plik (np. konfiguracja.php) zwykle zawiera zmienne i funkcje.
// Ponizej symulujemy jego zawartosc w tym samym pliku.
$konfiguracja_szkoly = [
	'nazwa' => 'Liceum nr 1',
	'rok_szkolny' => '2024/2025',
];

// Zmienne z dolaczonego pliku sa dostepne po include lub require
echo "Szkola: " . $konfiguracja_szkoly['nazwa'] . "<br />\n";
echo "Rok: " . $konfiguracja_szkoly['rok_szkolny'] . "<br />\n";

// Oczekiwany wynik:
// Szkola: Liceum nr 1<br />
// Rok: 2024/2025<br />


// Przyklad nr 2: include_once i require_once (dolaczenie tylko raz)
// Stala oznacza, ze plik zostal juz dolaczony
if (!defined('PLIK_ZALADOWANY')) {
	define('PLIK_ZALADOWANY', true);
	echo "Plik zaladowany po raz pierwszy<br />\n";
}

// Drugie dolaczenie tego samego kodu nic nie zmienia - stala juz istnieje
if (!defined('PLIK_ZALADOWANY')) {
	define('PLIK_ZALADOWANY', true);
	echo "Plik zaladowany po raz drugi<br />\n";
}

// Oczekiwany wynik:
// Plik zaladowany po raz pierwszy<br />


// Przyklad nr 3: przekazywanie przez wartosc i referencje
// Parametr przekazany przez wartosc - zmiana dotyczy tylko kopii
function zwiekszOcene(int $ocena): int
{
	$ocena = $ocena + 1;
	return $ocena;
}

$ocena_ucznia = 3;
zwiekszOcene($ocena_ucznia);
echo "Bez zmiany: " . $ocena_ucznia . "<br />\n";

// Oczekiwany wynik:
// Bez zmiany: 3<br />


// Przyklad nr 4: funkcja dolaczana z osobnego pliku
// Funkcja z pliku oceny.php (po require_once bylaby dostepna od razu)
function obliczSredniaPrzedmiotu(array $oceny_przedmiotu): float
{
	$suma_ocen = array_sum($oceny_przedmiotu); // suma wszystkich ocen
	return $suma_ocen / count($oceny_przedmiotu); // srednia
}

// Wywolanie w glownym pliku
$oceny_matematyki = [4, 5, 3, 5];
echo "Srednia: " . obliczSredniaPrzedmiotu($oceny_matematyki) . "<br />\n";

// Oczekiwany wynik:
// Srednia: 4.25<br />


// Przyklad nr 5: wartosc kontra referencja
// Funkcja przyjmuje ocene przez wartosc - zmiana kopii nie wplywa na oryginal
function podwyzszOcene(int $ocena): void
{
	$ocena = $ocena + 1;
}

// Funkcja przyjmuje ocene przez referencje - zmiana wplywa na oryginal
function podwyzszOcenePrzezReferencje(int &$ocena): void
{
	$ocena = $ocena + 1;
}

$ocena_ucznia = 3;
podwyzszOcene($ocena_ucznia);
echo "Po przekazaniu przez wartosc: " . $ocena_ucznia . "<br />\n";
podwyzszOcenePrzezReferencje($ocena_ucznia);
echo "Po przekazaniu przez referencje: " . $ocena_ucznia . "<br />\n";

// Oczekiwany wynik:
// Po przekazaniu przez wartosc: 3<br />
// Po przekazaniu przez referencje: 4<br />


// Przyklad nr 6: organizacja kodu w wielu plikach
// Plik: oceny.php - funkcja liczaca srednia (dolaczana przez require_once)
function obliczSredniaUcznia(array $oceny_ucznia): float
{
	$suma_ocen = 0;
	foreach ($oceny_ucznia as $ocena) {
		$suma_ocen += $ocena; // dodajemy kazda ocene do sumy
	}
	return $suma_ocen / count($oceny_ucznia); // srednia = suma / liczba ocen
}

// Plik: raport.php - funkcja wypisujaca wynik (dolaczana przez include)
function wypiszRaportUcznia(string $imie_ucznia, float $srednia_ucznia): void
{
	echo "Uczen: " . $imie_ucznia . "<br />\n";
	echo "Srednia: " . round($srednia_ucznia, 2) . "<br />\n";
}

// Plik glowny: uzywa obu funkcji
$imie_ucznia = 'Anna Kowalska';
$oceny_ucznia = [4, 5, 3, 5];
$srednia_ucznia = obliczSredniaUcznia($oceny_ucznia);
wypiszRaportUcznia($imie_ucznia, $srednia_ucznia);

// Oczekiwany wynik:
// Uczen: Anna Kowalska<br />
// Srednia: 4.25<br />

