# Zadanie rekrutacyjne — Senior PHP Developer

**Czas: 60–120 minut.** Uzupełnij aplikację konsolową, która pobiera zgłoszenia z MySQL i generuje raport w JSON. Dodaj też operację aktualizacji tematów zgłoszeń. Szkielet, schemat bazy, dane startowe i testy są już przygotowane.

## Wymagania techniczne

PHP 8.2+, PDO, Symfony Console, MySQL 8.4 i PHPUnit. Nie musisz dodawać pełnego frameworka Symfony, endpointów HTTP, ORM ani nowych zależności.

## Struktura kodu

- [`src/Command/`](src/Command/) — polecenie Symfony Console.
- [`src/Persistence/`](src/Persistence/) — połączenie PDO i repozytorium zgłoszeń (odczyt i aktualizacja).
- [`src/Ticket/`](src/Ticket/) — budowanie raportu, priorytety i ścieżki kategorii.

## Treść zadania

### Baza danych (MySQL)

1. **SQL — `TicketRepository::fetchAll()`.** Napisz jedno zapytanie SQL wykonywane przez PDO, bez ORM i bez filtrowania wyników w PHP. Zgłoszenie ma trafić do raportu tylko wtedy, gdy jest przypisane do zespołu (`teams`). Osoba obsługująca jest opcjonalna (`agents`); gdy jej nie ma, zwróć `null`. Zapytanie ma zwrócić pola `id`, `subject`, `team` (nazwa), `agent` (nazwa lub `null`), `category_id`, `priority` w kolejności rosnącej po `tickets.id`. Schemat i przykładowe dane są w `database/init.sql`.
2. **Aktualizacja danych — `TicketRepository::normalizeSubjectsForTeam(int $teamId): int`.** Zapisz temat (`tickets.subject`) małymi literami dla wszystkich zgłoszeń wskazanego zespołu, także tych bez osoby obsługującej. Obsłuż polskie litery, zachowaj spacje, cyfry i interpunkcję. Nie zmieniaj innych pól ani zgłoszeń innych zespołów lub bez zespołu. Zwróć liczbę rekordów, których temat faktycznie się zmienił. Ponowne wywołanie bez zmian w danych oraz wywołanie dla nieznanego zespołu mają zwrócić `0`. Nie dodawaj osobnej komendy CLI i nie wywołuj aktualizacji podczas generowania raportu.

   Załóż, że jeden zespół może mieć milion zgłoszeń. W opisie PR-a uzasadnij podejście: ile operacji wykonujesz na bazie, ile danych trafia do PHP i jakie ograniczenia widzisz przy takim wolumenie. Test sprawdza poprawność zapisu i liczbę zmienionych rekordów; skalowalność oceniamy na podstawie kodu i uzasadnienia.

### PHP

1. **Enum i sortowanie — `Priority` i `TicketReport::sortByPriority()`.** Uzupełnij natywny enum typu `string` o wartości `high`, `normal`, `low`. Metoda `rank()` ma odzwierciedlać tę kolejność od najwyższego priorytetu; konkretne liczby i nazwy przypadków są dowolne. Sortowanie ma korzystać z enuma, zachować klucze liczbowe i tekstowe oraz nie zmieniać kolejności zgłoszeń o tym samym priorytecie.
2. **Trait i rekurencja — `CategoryPathTrait::categoryPath()`.** W traicie używanym przez `TicketReport` rekurencyjnie przejdź drzewo w formacie z [`config/categories.php`](config/categories.php). Każdy węzeł ma `id`, `name` i tablicę `children`; identyfikatory są unikalne, a głębokość nie jest ograniczona na stałe. Zwróć ścieżkę od korzenia do wskazanej kategorii, np. `Product > Accounts > Permissions`. Dla kategorii głównej zwróć samą nazwę, a dla nieznanego ID rzuć `DomainException` z tym ID w wiadomości.
3. **Obsługa błędów — `ReportCommand::execute()`.** Obsłuż osobno `Exception` (np. błąd PDO lub kodowania JSON) i pozostałe `Throwable` (np. `TypeError`). W obu przypadkach zwróć `Command::FAILURE` (`1`), zostaw stdout pusty, a na stderr wypisz odpowiednio `Report could not be generated.` lub `Unexpected application error.` — w jednej linii, bez szczegółów błędu. Przy powodzeniu stdout ma zawierać jedną listę JSON, stderr ma pozostać pusty, a kod wyjścia to `Command::SUCCESS` (`0`).

## Sprawdzenie rozwiązania

Warunkiem zaliczenia jest przejście całego `composer test` bez wyłączania ani zmieniania dostarczonych testów i danych startowych. W przeglądzie kodu sprawdzimy też, czy rozwiązanie spełnia opisane wymagania techniczne.

Polecenie `php bin/console tickets:report` na danych startowych ma zwrócić zgłoszenia w kolejności `102, 105, 101, 106, 103`. Pierwszy rekord:

```json
{
  "id": 102,
  "subject": "Access denied",
  "team": "Operations",
  "agent": "Alex",
  "priority": "high",
  "category_path": "Product > Accounts > Permissions"
}
```

## Dokumentacja

- [Setup i uruchomienie](docs/setup.md) — klonowanie, instalacja, baza i testy.
- [Workflow: branch i Pull Request](docs/workflow.md) — konwencje i sposób oddania zadania.
