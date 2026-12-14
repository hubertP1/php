# PHP: Instrukcje dołączania plików - sposoby przekazywania argumentów

## Cele lekcji

Na tej lekcji poznasz sposoby dołączania plików z kodem do skryptu PHP
oraz dowiesz się, jak funkcje przyjmują argumenty przez wartość i przez
referencje. Umiejętności te pozwalają dzielić duży projekt na kilka plików
i unikać powtarzania kodu.

## Co będziesz umieć po tej lekcji?

- Dołączysz plik z kodem za pomocą `include`, `require`, `include_once` i `require_once`.
- Wyjaśnisz różnice między przekazywaniem przez wartość a przez referencję.
- Zmienisz oryginalną zmienną za pomocą funkcji z parametrem przez referencję.
- Podzielisz kod na kilka plików i użyjesz funkcji z osobnego pliku.

---

# Informacje

## Ogólne informacje

Duże programy nie powinny być zapisane w jednym pliku. Kod dzielimy na pliki
tematyczne, np. konfiguracje, funkcje do obliczeń i funkcje do wypisywania raportów.
Plik główny dołącza pozostałe pliki i korzysta z ich zawartości.

Przykłady:

- Konfiguracja szkoły - dane takie jak nazwa szkoły i rok szkolny.
- Obliczanie średniej - funkcje liczące średnią ocen ucznia.
- Raport - funkcje wypisujące dane ucznia na stronie.

## Dołączanie plików (include, require)

Dołączanie pliku (ang. file inclusion) - wstawienie zawartości innego pliku
PHP do aktualnie wykonywanego skryptu. Po dołączeniu zmienne i funkcje z tego
pliku są dostępne tak, jakby były napisane w pliku głównym.

## Dołączanie jednorazowe (include_once, require_once)

Dołączanie jednorazowe (ang. one-time inclusion) - plik zostaje dołączony
tylko przy pierwszym wywołaniu. Kolejne próby są pomijane.

## Przekazywanie przez wartość i referencję

Przekazywanie przez wartość (ang. pass by value) - funkcja dostaje kopię
zmiennej. Zmiany wewnątrz funkcji nie wpływają na oryginał.

Przekazywanie przez referencję (ang. pass by reference) - funkcja dostaje
dostęp do oryginalnej zmiennej. Oznacza się to znakiem `&` przed nazwą parametru.

---

# Przydatne funkcje / składnia / itd

## include i require

### Opis

`include` dołącza plik. Jeśli plik nie istnieje, PHP wypisze ostrzeżenie
i skrypt działa dalej. `require` dołącza plik, a przy błędzie kończy działanie skryptu.

### Skladnia

```php
include 'plik.php';
require 'plik.php';
```

### Przyklad

```php
<?php
// Dolaczony plik zwykle zawiera zmienne i funkcje (np. konfiguracja.php)
// Ponizej symulujemy jego zawartosc w tym samym pliku
$konfiguracja_szkoly = ['nazwa' => 'Liceum nr 1', 'rok_szkolny' => '2024/2025'];
// Zmienne z dolaczonego pliku sa dostepne po include lub require
echo "Szkola: " . $konfiguracja_szkoly['nazwa'] . "<br />\n";
echo "Rok: " . $konfiguracja_szkoly['rok_szkolny'] . "<br />\n";
```

Oczekiwany wynik:

```text
Szkola: Liceum nr 1<br />
Rok: 2024/2025<br />
```

### Cwiczenie

Zmien zmienna `$konfiguracja_szkoly` na tablice z trzema polami i wypisz je.

## include_once i require_once

### Opis

`include_once` i `require_once` dolaczaja plik tylko przy pierwszym wywolaniu.
Kolejne wywolania sa pomijane. Stala `defined` pozwala sprawdzic, czy kod
juz sie wykonal.

### Skladnia

```php
require_once 'plik.php';
```

### Przyklad

```php
<?php
// Stala oznacza, ze kod zostal juz wykonany
if (!defined('PLIK_ZALADOWANY')) {
	define('PLIK_ZALADOWANY', true);
	echo "Plik zaladowany po raz pierwszy<br />\n";
}
// Drugi blok sprawdza te sama stala - stala juz istnieje, wiec blok jest pominiety
if (!defined('PLIK_ZALADOWANY')) {
	define('PLIK_ZALADOWANY', true);
	echo "Plik zaladowany po raz drugi<br />\n";
}
```

Oczekiwany wynik:

```text
Plik zaladowany po raz pierwszy<br />
```

### Cwiczenie

Dodaj trzecie sprawdzenie stalej i wypisz, ile razy zostal wykonany kod.

## Przekazywanie przez wartosc i referencje

### Opis

Przez wartosc funkcja dostaje kopie zmiennej. Przez referencje (`&` przed
parametrem) funkcja pracuje na oryginale.

### Skladnia

```php
function nazwa(int &$parametr): void
```

### Przyklad

```php
<?php
// Parametr przekazany przez wartosc - zmiana dotyczy tylko kopii
function zwiekszOcene(int $ocena): int {
	$ocena = $ocena + 1;
	return $ocena;
}
$ocena_ucznia = 3;
zwiekszOcene($ocena_ucznia);
// Oryginalna zmienna nie zmienila sie, bo funkcja dostala kopie
echo "Bez zmiany: " . $ocena_ucznia . "<br />\n";
```

Oczekiwany wynik:

```text
Bez zmiany: 3<br />
```

### Cwiczenie

Napisz funkcje, ktora obniza ocene o 1 przez referencje.

## Funkcja dolaczana z osobnego pliku

### Opis

Funkcje z osobnego pliku wywoluje sie tak samo jak lokalne, po wczesniejszym
dolaczeniu pliku.

### Skladnia

```php
require_once 'oceny.php';
obliczSredniaPrzedmiotu($oceny);
```

### Przyklad

```php
<?php
// Funkcja z pliku oceny.php (po require_once bylaby dostepna od razu)
function obliczSredniaPrzedmiotu(array $oceny_przedmiotu): float {
	$suma_ocen = array_sum($oceny_przedmiotu); // suma wszystkich ocen
	return $suma_ocen / count($oceny_przedmiotu); // srednia
}
// Wywolanie w glownym pliku
$oceny_matematyki = [4, 5, 3, 5];
echo "Srednia: " . obliczSredniaPrzedmiotu($oceny_matematyki) . "<br />\n";
```

Oczekiwany wynik:

```text
Srednia: 4.25<br />
```

### Cwiczenie

Dodaj do funkcji parametr z nazwa przedmiotu i wypisz go razem z srednia.

---

# Przyklady

## Wartosc kontra referencja

### Opis

Porownanie dwoch funkcji. Tylko referencja zmienia oryginalna zmienna.

### Skladnia

```php
function podwyzszOcene(int $ocena): void
function podwyzszOcenePrzezReferencje(int &$ocena): void
```

### Przyklad

```php
<?php
// Funkcja przyjmuje ocene przez wartosc - zmiana kopii nie wplywa na oryginal
function podwyzszOcene(int $ocena): void {
	$ocena = $ocena + 1;
}
// Funkcja przyjmuje ocene przez referencje - zmiana wplywa na oryginal
function podwyzszOcenePrzezReferencje(int &$ocena): void {
	$ocena = $ocena + 1;
}
$ocena_ucznia = 3;
podwyzszOcene($ocena_ucznia);
echo "Po przekazaniu przez wartosc: " . $ocena_ucznia . "<br />\n";
podwyzszOcenePrzezReferencje($ocena_ucznia);
echo "Po przekazaniu przez referencje: " . $ocena_ucznia . "<br />\n";
```

Oczekiwany wynik:

```text
Po przekazaniu przez wartosc: 3<br />
Po przekazaniu przez referencje: 4<br />
```

### Cwiczenie

Dopisz trzecia funkcje przekazujaca ocene przez referencje i wypisz wynik.

## Organizacja kodu w wielu plikach

### Opis

Kod podzielony na pliki: funkcja liczaca srednia i funkcja wypisujaca raport.
Plik glowny z nich korzysta.

### Skladnia

```php
require_once 'oceny.php';
include 'raport.php';
```

### Przyklad

```php
<?php
// Plik: oceny.php - funkcja liczaca srednia (w praktyce dolaczana przez require_once)
function obliczSredniaUcznia(array $oceny_ucznia): float {
	$suma_ocen = 0;
	foreach ($oceny_ucznia as $ocena) {
		$suma_ocen += $ocena; // dodajemy kazda ocene do sumy
	}
	return $suma_ocen / count($oceny_ucznia); // srednia = suma / liczba ocen
}
// Plik: raport.php - funkcja wypisujaca wynik (w praktyce dolaczana przez include)
function wypiszRaportUcznia(string $imie_ucznia, float $srednia_ucznia): void {
	echo "Uczen: " . $imie_ucznia . "<br />\n";
	echo "Srednia: " . round($srednia_ucznia, 2) . "<br />\n";
}
// Plik glowny: uzywa obu funkcji
$imie_ucznia = 'Anna Kowalska';
$oceny_ucznia = [4, 5, 3, 5];
$srednia_ucznia = obliczSredniaUcznia($oceny_ucznia);
wypiszRaportUcznia($imie_ucznia, $srednia_ucznia);
```

Oczekiwany wynik:

```text
Uczen: Anna Kowalska<br />
Srednia: 4.25<br />
```

### Cwiczenie

Przenies funkcje wypisujaca raport do osobnego pliku i dolacz go przez `require_once`.

---

# Zadania

## Zadanie 1: Podnoszenie oceny przez referencje [LATWE]

Napisz funkcje przekazujaca ocene przez referencje, ktora podnosi ja o 1, ale nie
wyzej niz 6. Wywolaj ja dwa razy dla oceny 5 i wypisz wynik po kazdym wywolaniu.

## Zadanie 2: Liczenie ocen zaliczajacych [SREDNIE]

Napisz funkcje przekazujaca tablice przez wartosc, ktora zwraca liczbe ocen co
najmniej 3. Wypisz wynik dla tablicy [2, 3, 4, 1, 5].

## Zadanie 3: Dziennik ucznia [TRUDNE]

Napisz funkcje dodajaca ocene do dziennika przez referencje oraz funkcje liczaca
srednia przez wartosc. Dodaj do dziennika [4, 3] oceny 5 i 2, a nastepnie wypisz
liczbe ocen oraz srednia.

## Zadanie 4: Walidacja oceny [EXPERT]

Dodaj do funkcji dodajOcene z zadania 3 sprawdzenie, ze ocena miesci sie w zakresie 1-6,
i wypisz komunikat, gdy nie miesci sie.

---

# Podsumowanie

## Kluczowe wnioski

- `include` przy bledzie ostrzega, a `require` konczy skrypt.
- `include_once` i `require_once` dolaczaja plik tylko raz.
- Przekazanie przez wartosc tworzy kopie, a przez referencje (`&`) zmienia oryginal.
- Kod podzielony na pliki jest czytelniejszy i latwiejszy w utrzymaniu.

## Najczestsze bledy i pulapki

- Brak znaku `&` przy parametrze, ktory ma zmieniac oryginalna zmienna.
- Zerowanie sumy wewnatrz petli.
- Dolaczanie nieistniejacego pliku bez sprawdzenia sciezki.

## Dobre praktyki

- Uzywaj `require_once` do plikow z funkcjami, zeby uniknac ponownej deklaracji.
- Nadawaj zmiennym nazwy opisujace ich zawartosc, np. `$oceny_ucznia`.
- Komentuj kluczowe fragmenty kodu.

## Co dalej?

Sprobuj podzielic swoj wlasny projekt na kilka plikow, np. konfiguracja,
obliczenia i raport, i dolacz je w pliku glownym.
