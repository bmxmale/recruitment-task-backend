# Zadanie rekrutacyjne: raport zgłoszeń (Senior PHP)

**Czas: 60–120 minut.** Uzupełnij szkielet aplikacji konsolowej, która pobiera zgłoszenia z MySQL i zwraca raport w JSON. Nie musisz budować pełnej aplikacji Symfony: szkielet korzysta z komponentu Symfony Console i z PDO. Uruchomienie, schemat bazy i dane testowe są gotowe.

## Uruchomienie

Potrzebujesz PHP 8.2+ z `pdo_mysql` i rozszerzeniami wymaganymi przez PHPUnit, Composera oraz Dockera z Compose v2. Polecenia uruchamiaj z katalogu projektu.

```sh
composer install
docker compose up -d --wait db
composer test
```

Testy są w **PHPUnit**. Na starcie część ma nie przechodzić z powodu miejsc `TODO`. Samą część PHP możesz sprawdzić bez MySQL: `composer test:unit`. Testy integracyjne używają rzeczywistego MySQL 8.4 i nie są pomijane, gdy baza jest niedostępna.

Baza Compose domyślnie słucha pod `127.0.0.1:33077`. Jeśli port jest zajęty, przed uruchomieniem bazy i testów ustaw w tym samym terminalu np. `export DB_PORT=33078`. Możesz również użyć własnej instancji MySQL 8.4: zaimportuj `database/init.sql` do pustej bazy testowej i ustaw `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER` oraz `DB_PASSWORD`. Domyślne dane to baza i użytkownik `support` oraz lokalne hasło `local-support-password`.

Po zakończeniu `docker compose down` zatrzymuje bazę. `docker compose down -v` dodatkowo usuwa dane **tej testowej bazy** i umożliwia ponowne zasianie ich przy następnym starcie.

## Co zaimplementować

1. **SQL — `TicketRepository::fetchAll()`.** Napisz jedno zapytanie SQL wykonywane przez PDO, bez ORM i bez filtrowania wyników w PHP. Zgłoszenie ma trafić do raportu tylko wtedy, gdy jest przypisane do zespołu (`INNER JOIN` z `teams`). Osoba obsługująca jest opcjonalna (`LEFT JOIN` z `agents`); gdy jej nie ma, zwróć `null`. Zapytanie ma zwrócić pola `id`, `subject`, `team` (nazwa), `agent` (nazwa lub `null`), `category_id`, `priority` w kolejności rosnącej po `tickets.id`. Schemat i przykładowe dane są w `database/init.sql`.
2. **Enum i sortowanie — `Priority` i `TicketReport::sortByPriority()`.** Uzupełnij natywny enum typu `string` o wartości `high`, `normal`, `low`. Metoda `rank()` ma odzwierciedlać tę kolejność od najwyższego priorytetu; konkretne liczby i nazwy przypadków są dowolne. Sortowanie ma korzystać z enuma, zachować wszystkie klucze (liczbowe i tekstowe) i pozostawić pierwotną kolejność zgłoszeń o tym samym priorytecie.
3. **Trait i rekurencja — `CategoryPathTrait::categoryPath()`.** Trzymając logikę w traicie używanym przez `TicketReport`, rekurencyjnie przejdź drzewo w formacie z `config/categories.php`. Każdy węzeł ma `id`, `name` i tablicę `children`; identyfikatory są unikalne, a głębokość nie jest ograniczona na stałe. Zwróć ścieżkę od korzenia do wskazanej kategorii, np. `Product > Accounts > Permissions`. Dla kategorii głównej zwróć samą nazwę, a dla nieznanego ID rzuć `DomainException` z tym ID w wiadomości.
4. **Obsługa błędów — `ReportCommand::execute()`.** Obsłuż osobno `Exception` (także np. błąd PDO lub kodowania JSON) i pozostałe `Throwable` (np. `TypeError`). Dla obu zwróć `Command::FAILURE` (`1`), zostaw stdout pusty, a na stderr wypisz, odpowiednio, `Report could not be generated.` lub `Unexpected application error.` (jedna linia, bez szczegółów błędu). Przy powodzeniu pozostaw istniejące zachowanie: stdout zawiera jedną listę JSON, stderr pozostaje pusty, a kod wyjścia to `Command::SUCCESS` (`0`).

## Sprawdzenie rozwiązania

```sh
composer test
php bin/console tickets:report
```

Na danych startowych raport ma zawierać zgłoszenia w kolejności `102, 105, 101, 106, 103`. Pierwszy rekord ma taką postać:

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

Warunkiem zaliczenia jest przejście całego `composer test` bez wyłączania ani zmieniania dostarczonych testów i danych startowych. W przeglądzie kodu sprawdzimy też, czy rozwiązanie rzeczywiście używa rekurencji w traicie, enuma do sortowania, jednego zapytania z `INNER JOIN` i `LEFT JOIN` oraz osobnej obsługi `Exception` i pozostałych `Throwable`. Nie musisz dodawać endpointów HTTP, ORM ani nowych zależności.
