# PHP: Tablice asocjacyjne, operacje na tablicach

## Cele lekcji

Na tej lekcji poznasz tablice asocjacyjne, w których zamiast numerów indeksów
używasz kluczy tekstowych. Nauczysz się odczytywać klucze i wartości w pętli
foreach, sprawdzać istnienie klucza, usuwać wpisy oraz sortować tablicę po kluczach.
Te umiejętności są podstawą pracy z danymi w aplikacjach, np. w systemie
zarządzania szkołą, gdzie uczniów i ich oceny przechowuje się w tablicach asocjacyjnych.

## Co będziesz umieć po tej lekcji?

- Utworzysz tablicę asocjacyjną z kluczami tekstowymi.
- Wypiszesz klucze i wartości tablicy w pętli foreach.
- Sprawdzisz istnienie klucza funkcją array_key_exists.
- Usuniesz wpis z tablicy instrukcją unset.
- Posortujesz tablicę po kluczach funkcjami ksort i krsort.

---

# Informacje

## Ogólne informacje

Tablica w PHP to uporządkowany zbiór wartości. Tablica indeksowana używa numerów
(0, 1, 2...) jako kluczy. Tablica asocjacyjna używa kluczy tekstowych, dzięki czemu
każdy element można opisać nazwą, np. imieniem ucznia lub nazwą klasy.

Przykłady:

- Tablica indeksowana - wartości mają numery 0, 1, 2 itd.
- Tablica asocjacyjna (associative array) - wartości mają klucze tekstowe.
- Klucz (key) - nazwa, pod którą zapisana jest wartość w tablicy.
- Wartość (value) - dane przechowywane pod kluczem.

## Tablica asocjacyjna (associative array)

Tablica asocjacyjna to tablica, w której każdy element ma klucz tekstowy.
Pary klucz-wartość zapisuje się w nawiasach kwadratowych, oddzielając klucz
od wartości znakiem `=>`.

```php
<?php
// Tablica asocjacyjna: imiona uczniów jako klucze, oceny jako wartości
$ocenyUcznia = ['Anna' => 5, 'Jan' => 3];

// Dostęp do wartości przez klucz w nawiasach kwadratowych
echo $ocenyUcznia['Anna'] . '<br />';

$uczen = [
	'imie' => 'Ala',
	'nazwisko' => 'Makota',
	'klasa' => '2B'
];
echo "{$uczen['imie']} {$uczen['nazwisko']} z klasy {$uczen['klasa']}";
```

Oczekiwany wynik:

```text
5<br />
```

## Klucz tekstowy

Klucz tekstowy to łańcuch znaków, np. `'Anna'` lub `'2B'`. Klucze muszą być
unikalne - dwa wpisy o tym samym kluczu nadpisują się nawzajem.

---

# Przydatne funkcje / składnia / itd

## foreach z kluczami

### Opis

Pętla foreach z dwiema zmiennymi pobiera klucz i wartość każdego elementu tablicy.
Zmienna przed `=>` to klucz, zmienna za `=>` to wartość.

### Składnia

```php
foreach ($tablica as $klucz => $wartosc) {
	// instrukcje wykonywane dla każdego elementu
}
```

### Przykład

```php
<?php
// Tablica asocjacyjna: imiona uczniów jako klucze, oceny jako wartości
$ocenyUcznia = ['Anna' => 5, 'Jan' => 3];

// foreach pobiera klucz (imię) i wartość (ocenę) w każdym obrocie
foreach ($ocenyUcznia as $imieUcznia => $ocena) {
	// Kropka łączy tekst z wartością, <br /> tworzy nową linię w HTML
	echo "$imieUcznia: $ocena<br />";
}
```

Oczekiwany wynik:

```text
Anna: 5<br />
Jan: 3<br />
```

### Zadanie

Utwórz tablicę `$liczbaUczniow`, w której kluczami są nazwy klas, a wartościami
liczba uczniów. Użyj pętli foreach, aby wypisać w każdej linii nazwę klasy
i liczbę uczniów.

## array_keys i array_values

### Opis

Funkcja `array_keys` zwraca klucze tablicy, a `array_values` jej wartości.
Obie zwracają nową tablicę indeksowaną od zera.

### Składnia

```php
array_keys($tablica);
array_values($tablica);
```

### Przykład

```php
<?php
// Tablica asocjacyjna: nazwa przedmiotu jako klucz, liczba godzin jako wartość
$godzinyPrzedmiotow = ['matematyka' => 4, 'polski' => 3, 'historia' => 2];

// array_keys zwraca listę kluczy
$przedmioty = array_keys($godzinyPrzedmiotow);
// implode skleja elementy tablicy w tekst oddzielony przecinkami
echo implode(', ', $przedmioty) . '<br />';

// array_values zwraca listę wartości
$godziny = array_values($godzinyPrzedmiotow);
echo implode(', ', $godziny) . '<br />';
```

Oczekiwany wynik:

```text
matematyka, polski, historia<br />
4, 3, 2<br />
```

### Zadanie

Utwórz tablicę `$godzinyPrzedmiotow` z trzema przedmiotami i ich godzinami.
Wypisz wartości tej tablicy funkcją `array_values`, połączone przecinkami.

## array_key_exists

### Opis

Funkcja `array_key_exists` sprawdza, czy klucz istnieje w tablicy. Zwraca `true`
lub `false` niezależnie od tego, jaka wartość znajduje się pod kluczem.

### Składnia

```php
array_key_exists($klucz, $tablica);
```

### Przykład

```php
<?php
// Tablica asocjacyjna: imiona uczniów jako klucze, oceny jako wartości
$ocenyUcznia = ['Anna' => 5, 'Jan' => 3];

// Zwraca true, gdy klucz 'Jan' istnieje w tablicy
$czyJanJest = array_key_exists('Jan', $ocenyUcznia);
echo 'Jan jest w tablicy: ' . ($czyJanJest ? 'tak' : 'nie') . '<br />';

// Zwraca false, bo klucza 'Olek' nie ma w tablicy
$czyOlekJest = array_key_exists('Olek', $ocenyUcznia);
echo 'Olek jest w tablicy: ' . ($czyOlekJest ? 'tak' : 'nie') . '<br />';
```

Oczekiwany wynik:

```text
Jan jest w tablicy: tak<br />
Olek jest w tablicy: nie<br />
```

### Zadanie

Utwórz tablicę z nazwami klas jako kluczami. Sprawdź funkcją `array_key_exists`,
czy istnieje klasa `'4D'`, i wypisz wynik w postaci `tak` lub `nie`.

## isset

### Opis

Instrukcja `isset` sprawdza, czy istnieje zmienna/klucz w tablicy i czy jego wartość nie jest `null`. Zwraca `true` lub `false`.

### Składnia

```php
isset($tablica[$klucz]);
isset($jakasZmienna)
```

### Przykład

```php
<?php
$ocenyUcznia = ['Anna' => 5, 'Jan' => 3, 'Kasia' => 4];

echo 'Jan istnieje: ' . (isset($ocenyUcznia['Jan']) ? 'tak' : 'nie') . '<br />';
echo 'Olek istnieje: ' . (isset($ocenyUcznia['Olek']) ? 'tak' : 'nie') . '<br />';
```

Oczekiwany wynik:

```text
Jan istnieje: tak<br />
Olek istnieje: nie<br />
```

### Zadanie

Utwórz tablicę z trzema klasami i liczbą uczniów w każdej. Sprawdź funkcją `isset`, czy istnieje klasa `'4D'` i wypisz wynik w postaci `tak` lub `nie`.

## unset

### Opis

Instrukcja `unset` usuwa wskazany klucz wraz z jego wartością. Pozostałe
elementy tablicy nie zmieniają się.

### Składnia

```php
unset($tablica[$klucz]);
```

### Przykład

```php
<?php
// Tablica asocjacyjna: imiona uczniów jako klucze, oceny jako wartości
$ocenyUcznia = ['Anna' => 5, 'Jan' => 3, 'Kasia' => 4];

// unset usuwa klucz 'Jan' razem z jego wartością
unset($ocenyUcznia['Jan']);

// count zwraca liczbę elementów po usunięciu
echo 'Liczba uczniów: ' . count($ocenyUcznia) . '<br />';
echo 'Pozostali: ' . implode(', ', array_keys($ocenyUcznia)) . '<br />';
```

Oczekiwany wynik:

```text
Liczba uczniów: 2<br />
Pozostali: Anna, Kasia<br />
```

### Zadanie

Utwórz tablicę z trzema klasami i liczbą uczniów w każdej. Usuń jedną klasę
instrukcją `unset`, a następnie wypisz liczbę pozostałych klas funkcją `count`.

## Sortowanie po kluczach: ksort i krsort

### Opis

Funkcja `ksort` sortuje tablicę po kluczach rosnąco, a `krsort` malejąco.
Wartości zawsze zachowują pary z kluczami.

### Składnia

```php
ksort($tablica);
krsort($tablica);
```

### Przykład

```php
<?php
// Tablica asocjacyjna: imiona uczniów jako klucze, oceny jako wartości
$ocenyUcznia = ['Kasia' => 4, 'Anna' => 5, 'Jan' => 3];

// ksort sortuje klucze alfabetycznie, wartości idą za kluczami
ksort($ocenyUcznia);

foreach ($ocenyUcznia as $imieUcznia => $ocena) {
	echo "$imieUcznia: $ocena<br />";
}
```

Oczekiwany wynik:

```text
Anna: 5<br />
Jan: 3<br />
Kasia: 4<br />
```

### Zadanie

Utwórz tablicę z trzema uczniami i ich ocenami. Posortuj ją funkcją `krsort`
i wypisz każdego ucznia w osobnej linii.

---

# Przykłady

## Przykład 1: Oceny klasy i brakujący klucz

### Opis

Tablica asocjacyjna łączy klucze tekstowe z wartościami. Pętla foreach odczytuje
każdą parę klucz-wartość.

### Przykład

```php
<?php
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
```

Oczekiwany wynik:

```text
Uczniów: 3<br />
Anna ma ocenę 5<br />
Jan ma ocenę 3<br />
Kasia ma ocenę 4<br />
Imiona: Anna, Jan, Kasia<br />
```

### Zadanie

Dopisz do tablicy `$ocenyKlasy` trzeciego ucznia i wypisz jego ocenę,
odczytując ją przez klucz.

### Typowy błąd

Odczyt klucza numerycznego `0` z tablicy, która ma tylko klucze tekstowe, kończy się
ostrzeżeniem `Undefined array key 0`. Odczytuj wartości przez klucze tekstowe,
np. `$ocenyKlasy['Anna']`.

## Przykład 2: Usuwanie ucznia z klasy

### Opis

Najpierw sprawdzasz, czy klucz istnieje, a następnie usuwasz go instrukcją `unset`.

### Przykład

```php
<?php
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
```

Oczekiwany wynik:

```text
Jan w klasie: nie<br />
Uczniów: 2<br />
```

### Zadanie

Usuń z tablicy `$ocenyKlasy` ucznia o imieniu `'Kasia'` i sprawdź, czy klucz
nadal istnieje.

### Typowy błąd

Przypisanie `null` do klucza nie usuwa go z tablicy. Klucz nadal istnieje,
a liczba uczniów się nie zmienia. Do usunięcia klucza używaj `unset`.

## Przykład 3: Sortowanie ocen po imionach

### Opis

Funkcje `ksort` i `krsort` zmieniają kolejność wpisów, zachowując pary klucz-wartość.

### Przykład

```php
<?php
// Tablica asocjacyjna: imiona uczniów jako klucze, oceny jako wartości
$ocenyKlasy = ['Kasia' => 4, 'Anna' => 5, 'Jan' => 3];

// ksort sortuje po kluczach rosnąco (alfabetycznie)
ksort($ocenyKlasy);
echo 'Rosnąco: ' . implode(', ', array_keys($ocenyKlasy)) . '<br />';

// krsort sortuje po kluczach malejąco
krsort($ocenyKlasy);
echo 'Malejąco: ' . implode(', ', array_keys($ocenyKlasy)) . '<br />';
```

Oczekiwany wynik:

```text
Rosnąco: Anna, Jan, Kasia<br />
Malejąco: Kasia, Jan, Anna<br />
```

### Zadanie

Wypisz tablicę `$ocenyKlasy` posortowaną malejąco po imieniu funkcją `krsort`,
pokazując każdego ucznia wraz z oceną.

---

# Zadania

## Zadanie 1: [ŁATWE] rozgrzewka

Utwórz tablicę `$liczbaUczniow`, w której kluczami są nazwy klas, a wartościami
liczba uczniów. Użyj danych: `'1A' => 24`, `'2B' => 27`, `'3C' => 22`.
Wypisz wszystkie klucze tablicy, oddzielone przecinkami.
Zapisz rozwiązanie w ścieżce `NazwiskoImieUcznia/zadanie1.php`.

## Zadanie 2: [ŚREDNIE] praktyka

Utwórz tablicę `$liczbaUczniow` z danymi: `'1A' => 24`, `'2B' => 27`, `'3C' => 22`.
Sprawdź funkcją `array_key_exists`, czy klasa `'2B'` istnieje, i wypisz wynik.
Następnie usuń klasę `'3C'` instrukcją `unset` i wypisz liczbę pozostałych klas.
Zapisz rozwiązanie w ścieżce `NazwiskoImieUcznia/zadanie2.php`.

## Zadanie 3: [TRUDNE] wyzwanie

Utwórz tablicę `$liczbaUczniow` z danymi: `'1A' => 24`, `'3C' => 22`, `'2B' => 27`.
Posortuj klasy rosnąco po nazwie funkcją `ksort`. Wypisz każdą klasę w formacie
`klasa: liczba uczniów`. Następnie oblicz sumę uczniów wszystkich klas w pętli
foreach i wypisz ją w formacie `Suma: liczba`.
Zapisz rozwiązanie w ścieżce `NazwiskoImieUcznia/zadanie3.php`.

## Zadanie 4: [EXPERT] rozszerzenie

Rozszerz rozwiązanie zadania 3. Przed wypisaniem sumy sprawdź, czy klasa `'4D'`
istnieje w tablicy. Jeśli nie istnieje, dopisz ją do tablicy z liczbą 20 uczniów
i wypisz sumę ponownie.
Zapisz rozwiązanie w ścieżce `NazwiskoImieUcznia/zadanie4.php`.

---

# Podsumowanie

## Kluczowe wnioski

- Tablica asocjacyjna używa kluczy tekstowych zamiast numerów indeksów.
- Pętla foreach z `$klucz => $wartosc` pozwala odczytać parę klucz-wartość.
- `array_key_exists` sprawdza istnienie klucza, niezależnie od wartości.
- `unset` usuwa klucz razem z wartością.
- `ksort` i `krsort` sortują tablicę po kluczach, zachowując pary.

## Najczęstsze błędy

- Odwoływanie się do kluczy numerycznych w tablicy z kluczami tekstowymi.
- Przypisanie `null` zamiast `unset` do usunięcia klucza.
- Literówka w kluczu, np. `'anna'` zamiast `'Anna'`. Klucze są rozróżniane wielkością liter.
- Mylenie `array_keys` z `array_values`.

## Dobre praktyki

- Nadawaj kluczom opisowe nazwy, np. imiona uczniów lub nazwy klas.
- Przed odczytem lub usunięciem klucza sprawdź jego istnienie funkcją `array_key_exists`.
- Używaj opisowych nazw zmiennych, np. `$ocenyKlasy` zamiast `$a`.
- Korzystaj z formatowania kodu w VS Code, aby kod był czytelny.

## Co dalej?

- Przechowaj w tablicy asocjacyjnej dane z własnego projektu, np. wyniki sprawdzianów.
- Połącz pętlę foreach z funkcjami `array_keys`, `array_values` i sortowaniem.
- Sprawdź w dokumentacji PHP funkcje `asort` i `arsort`, które sortują po wartościach.
