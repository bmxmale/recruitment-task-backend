# Zadanie rekrutacyjne — Senior PHP Developer

**Czas: 60–120 minut.** Uzupełnij aplikację konsolową, która pobiera zgłoszenia z MySQL i generuje raport w JSON. Dodaj też operację aktualizacji tematów zgłoszeń. Szkielet, schemat bazy, dane startowe i testy są już przygotowane.

## Wymagania techniczne

PHP 8.2+ z `intl` i `pdo_mysql`, Symfony Console, MySQL 8.4 i PHPUnit. Nie musisz dodawać pełnego frameworka Symfony, endpointów HTTP, ORM ani nowych zależności.

## Struktura kodu

- [`src/Command/`](src/Command/) — polecenie Symfony Console.
- [`src/Persistence/`](src/Persistence/) — połączenie PDO i repozytorium zgłoszeń (odczyt i aktualizacja).
- [`src/Ticket/`](src/Ticket/) — budowanie raportu, priorytety, numery referencyjne i sortowanie.
- [`src/Search/`](src/Search/) — niezależne ćwiczenie z wyszukiwania binarnego.

## Treść zadania

### Baza danych (MySQL)

1. **SQL — `TicketRepository::fetchAll()`.** Napisz jedno zapytanie SQL wykonywane przez PDO, bez ORM i bez filtrowania wyników w PHP. Zgłoszenie ma trafić do raportu tylko wtedy, gdy jest przypisane do zespołu (`teams`). Osoba obsługująca jest opcjonalna (`agents`); gdy jej nie ma, zwróć `null`. Zapytanie ma zwrócić pola `id`, `subject`, `team` (nazwa), `agent` (nazwa lub `null`), `category_id`, `priority` w kolejności rosnącej po `tickets.id`. Schemat i przykładowe dane są w `database/init.sql`.
2. **Aktualizacja danych — `TicketRepository::normalizeSubjectsForTeam(int $teamId): int`.** Zapisz temat (`tickets.subject`) małymi literami dla wszystkich zgłoszeń wskazanego zespołu, także tych bez osoby obsługującej. Obsłuż polskie litery, zachowaj spacje, cyfry i interpunkcję. Nie zmieniaj innych pól ani zgłoszeń innych zespołów lub bez zespołu. Zwróć liczbę rekordów, których temat faktycznie się zmienił. Ponowne wywołanie bez zmian w danych oraz wywołanie dla nieznanego zespołu mają zwrócić `0`. Nie dodawaj osobnej komendy CLI i nie wywołuj aktualizacji podczas generowania raportu.

   Załóż, że jeden zespół może mieć milion zgłoszeń. W opisie PR-a uzasadnij podejście: ile operacji wykonujesz na bazie, ile danych trafia do PHP i jakie ograniczenia widzisz przy takim wolumenie. Test sprawdza poprawność zapisu i liczbę zmienionych rekordów; skalowalność oceniamy na podstawie kodu i uzasadnienia.

### PHP

1. **Enum — [`Priority`](src/Ticket/Priority.php).** Uzupełnij natywny enum typu `string` o wartości `high`, `normal`, `low`. Metoda `responseTimeHours()` ma zwracać maksymalny czas na pierwszą odpowiedź: odpowiednio 2, 8 i 24 godziny. Raport używa tej reguły do wypełnienia `response_time_hours`; priorytet nie wpływa na kolejność zgłoszeń.
2. **Trait — [`TicketReferenceTrait::ticketReference()`](src/Ticket/TicketReferenceTrait.php).** Na podstawie dodatniego ID zbuduj numer referencyjny z prefiksem `TKT-` i co najmniej sześcioma cyframi: `42` → `TKT-000042`, `1234567` → `TKT-1234567`. Logika ma działać zarówno w raporcie, jak i w innej klasie korzystającej z traita (np. przy tworzeniu tematu powiadomienia), bez zależności od tych klas.
3. **Sortowanie — [`TicketSubjectSorter::sort()`](src/Ticket/TicketSubjectSorter.php).** Posortuj zgłoszenia rosnąco po `subject` według polskiej kolejności alfabetycznej (`pl_PL`), bez rozróżniania wielkości liter, ale z rozróżnianiem polskich znaków (np. `L` przed `Ł`, `Z` przed `Ź` przed `Ż`). Zachowaj klucze liczbowe i tekstowe, wartości oraz kolejność zgłoszeń, których tematy są równe według tego porównania. Dane wejściowe nie muszą zawierać priorytetu.
4. **Rekurencja — [`NumberGuesser::find()`](src/Search/NumberGuesser.php).** Odgadnij ukrytą liczbę całkowitą w domkniętym zakresie `[$min, $max]` metodą rekurencyjnego wyszukiwania binarnego. Wywołanie `$compare($guess)` zwraca wartość ujemną, gdy ukryta liczba jest mniejsza od próby, `0` przy trafieniu i wartość dodatnią, gdy jest większa. Zwróć odgadniętą liczbę lub `null`, jeśli jej nie ma w zakresie. Dla pustego zakresu nie wywołuj `$compare`. Granice mieszczą się między −1 000 000 000 i 1 000 000 000; dla zakresu od 1 do 1 000 000 wystarczy najwyżej 20 prób. To osobne zadanie sprawdzane testem, bez zmian w CLI.
5. **Obsługa błędów — `ReportCommand::execute()`.** Obsłuż osobno `Exception` (np. błąd PDO lub kodowania JSON) i pozostałe `Throwable` (np. `TypeError`). W obu przypadkach zwróć `Command::FAILURE` (`1`), zostaw stdout pusty, a na stderr wypisz odpowiednio `Report could not be generated.` lub `Unexpected application error.` — w jednej linii, bez szczegółów błędu. Przy powodzeniu stdout ma zawierać jedną listę JSON, stderr ma pozostać pusty, a kod wyjścia to `Command::SUCCESS` (`0`).

## Sprawdzenie rozwiązania

Warunkiem zaliczenia jest przejście całego `composer test` bez wyłączania ani zmieniania dostarczonych testów i danych startowych. W przeglądzie kodu sprawdzimy też, czy rozwiązanie spełnia opisane wymagania techniczne.

Polecenie `php bin/console tickets:report` na danych startowych ma zwrócić zgłoszenia w kolejności `107, 108, 105, 102, 106, 103, 101`. Tematy zaczynają się kolejno od `C`, `Ć`, `L`, `Ł`, `Z`, `Ź`, `Ż`. Pierwszy rekord:

```json
{
  "id": 107,
  "reference": "TKT-000107",
  "subject": "Cło naliczone błędnie",
  "team": "Rozliczenia",
  "agent": "Michał Żak",
  "priority": "low",
  "response_time_hours": 24,
  "category_path": "Rozliczenia > Faktury"
}
```

## Dokumentacja

- [Setup i uruchomienie](docs/setup.md) — klonowanie, instalacja, baza i testy.
- [Workflow: branch i Pull Request](docs/workflow.md) — konwencje i sposób oddania zadania.
