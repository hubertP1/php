# PHP: Funkcje

## Cele lekcji

Na tej lekcji poznasz funkcje w PHP. Funkcja grupuje kod pod nazwą, dzięki czemu można go wielokrotnie wywoływać. Nauczysz się przekazywać dane, zwracać wynik, używać wartości domyślnych i rozumieć zakres zmiennych.

## Co będziesz umieć po tej lekcji?

- Zdefiniujesz funkcję i wywołasz ją z argumentami.
- Odróżnisz parametr od argumentu.
- Użyjesz wartości domyślnej parametru oraz instrukcji `return`.
- Wyjaśnisz zakres zmiennych i rolę słowa `global`.

---

# Informacje

## Ogólne informacje

Funkcje dzielą program na mniejsze, zrozumiałe części. Zamiast kopiować kod, piszesz go raz i wywołujesz w potrzebnym miejscu.

Przykłady:

- Funkcja (function) - nazwany fragment kodu, który można wielokrotnie wywołać.
- Parametr (parameter) - zmienna w definicji funkcji, która przyjmuje dane.
- Argument (argument) - konkretna wartość przekazana przy wywołaniu.
- Wartość zwracana (return value) - wynik oddany do miejsca wywołania.
- Zakres zmiennych (variable scope) - miejsce, w którym zmienna jest widoczna.

---

# Przydatne funkcje / składnia / itd

## Definicja i wywołanie funkcji

### Opis

Funkcja grupuje kod pod nazwą, którą możesz wielokrotnie wywołać.

### Składnia

```php
function nazwa($parametr) {
	// ciało funkcji
}

function nazwa($parametr = 'wartość domyślna') {
	// ciało funkcji
}
```

### Przykład

```php
<?php
// Definicja funkcji przyjmującej imię ucznia
function powitajUcznia($imie = 'gościu') {
	// Zwraca tekst powitania z nową linią HTML
	return "Witaj, " . $imie . "!<br />";
}
// Wywołanie funkcji z argumentem
echo powitajUcznia("Anna");
echo powitajUcznia("Jan");
echo powitajUcznia();
// Wynik:
// Witaj, Anna!<br />
// Witaj, Jan!<br />
// Witaj, gościu!<br />
```

### Ćwiczenie

Zdefiniuj funkcję wypisującą powitanie dla dowolnego ucznia i wywołaj ją dwa razy.

---

## Zakres zmiennych

### Opis

Zmienna zdefiniowana wewnątrz funkcji jest lokalna i nie jest widoczna poza nią. Zmienna zdefiniowana poza funkcją jest globalna i nie jest automatycznie widoczna wewnątrz funkcji. Słowo `global` pozwala użyć zmiennej globalnej wewnątrz funkcji.

### Składnia

```php
function nazwa() {
	global $zmienna;
}
```

### Przykład

```php
<?php
$licznik_lekcji_1 = 10;
$licznik_lekcji_2 = 10;

function pokazLokalna() {
	// Zmienna lokalna istnieje tylko w tej funkcji
	$wiadomosc = "Jestem lokalna";
	echo $wiadomosc . "<br />";
}

function zwiekszLicznik() {
	// Dostęp do zmiennej globalnej dzięki słowu global
	global $licznik_lekcji_1;
	$licznik_lekcji_1++;

	$_GLOBALS['licznik_lekcji_2']++;
}

pokazLokalna();
zwiekszLicznik();
echo "Licznik: " . $licznik_lekcji_1 . "<br />";
// Wynik:
// Jestem lokalna<br />
// Licznik: 11<br />
```

### Ćwiczenie

Napisz funkcję zmniejszającą `$licznik_lekcji` o 1 z użyciem `global`. Wywołaj ją i przewiduj wynik przed uruchomieniem.

---

# Przykłady

## Koszt lekcji z parametrami i return

### Opis

Parametr z wartością domyślną i `return` wspólnie tworzą wynik funkcji.

### Przykład

```php
<?php
// Funkcja liczy koszt lekcji dodatkowej dla klasy
function obliczKosztLekcji($liczba_godzin, $stawka = 50) {
	// Wynik to iloczyn godzin i stawki
	return $liczba_godzin * $stawka;
}
// Wywołanie ze stawką domyślną
echo "Koszt 2 godzin: " . obliczKosztLekcji(2) . " zł<br />";
// Wywołanie z podaną stawką
echo "Koszt 4 godzin: " . obliczKosztLekcji(4, 40) . " zł<br />";
// Wynik:
// Koszt 2 godzin: 100 zł<br />
// Koszt 4 godzin: 160 zł<br />
```

### Ćwiczenie

Zmień domyślną stawkę na 60 i dodaj wywołanie dla 3 godzin. Przewiduj wynik przed uruchomieniem.

---

# Zadania

## Zadanie 1: [ŁATWE] rozgrzewka

Napisz funkcję obliczającą koszt zakupu zeszytów z domyślną ceną 4 zł za sztukę. Wypisz koszt dla 3 zeszytów oraz dla 5 zeszytów po 6 zł.

## Zadanie 2: [ŚREDNIE] praktyka

Napisz funkcję zwracającą "zdał", gdy ocena jest co najmniej 2, w przeciwnym razie "nie zdał". Wypisz wynik dla każdej oceny z listy `[4, 1, 2, 5]`.

## Zadanie 3: [TRUDNE] wyzwanie

Napisz rekurencyjną funkcję `sumaCyfr` sumującą cyfry liczby. Następnie za pomocą funkcji anonimowej wybierz oceny większe lub równe 4 z listy `[4, 5, 3, 6]` i wypisz ich liczbę.

## Zadanie 4: [EXPERT] rozszerzenie

Rozszerz funkcję `sumaCyfr` o parametr `$system_liczbowy` z wartością domyślną 10 i obsłuż zapis w systemie dwójkowym.

---

# Podsumowanie

## Kluczowe wnioski

- Funkcja grupuje kod i pozwala go wielokrotnie wywoływać.
- Parametr to zmienna w definicji, argument to wartość przekazana przy wywołaniu.
- `return` zwraca wynik do miejsca wywołania.

## Najczęstsze błędy

- Wypisywanie wyniku zamiast użycia `return`.
- Pomylenie parametru z argumentem.

## Dobre praktyki

- Nadawaj funkcjom nazwy opisujące ich działanie.
- Używaj opisowych nazw zmiennych.

## Co dalej?

Dodawaj własne funkcje do swojego programu i sprawdzaj wyniki przed uruchomieniem.
