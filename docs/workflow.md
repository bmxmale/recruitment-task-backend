# Workflow — branch i Pull Request

Pracuj na osobnym branchu utworzonym z `main`. Nie wysyłaj zmian bezpośrednio na `main`.

## 1. Utwórz branch

| Prefiks | Zastosowanie | Przykład |
| --- | --- | --- |
| `feature/` | Nowa funkcjonalność | `feature/ticket-report` |
| `fix/` | Poprawka błędu | `fix/ticket-report-output` |
| `test/` | Zmiana testów | `test/ticket-normalization` |
| `docs/` | Zmiana dokumentacji | `docs/setup-clarification` |

```sh
git switch main
git switch -c feature/ticket-report
```

Rozwiązanie zadania może trafić do jednego PR-a. Nie dołączaj do niego zmian niezwiązanych z zadaniem.

## 2. Zapisuj logiczne commity

Stosuj [Conventional Commits](https://www.conventionalcommits.org/), np. `feat: add ticket report query` lub `feat: normalize ticket subjects`. Dziel pracę na samodzielne kroki, zamiast zapisywać całość w jednym commicie typu `final version`.

## 3. Sprawdź rozwiązanie

Po wykonaniu [setupu](setup.md) uruchom pełny zestaw testów i ręcznie sprawdź raport:

```sh
composer test
php bin/console tickets:report
```

Oczekiwany wynik raportu opisano w [README](../README.md#sprawdzenie-rozwiązania). Nie zmieniaj dostarczonych testów ani danych startowych.

## 4. Otwórz Pull Request

```sh
git push -u origin feature/ticket-report
```

Otwórz PR z brancha rozwiązania do `main` w repozytorium udostępnionym Ci do zadania. Uwzględnij w opisie:

```markdown
## Opis i motywacja

Co zostało zrobione i dlaczego.

## Kluczowe decyzje techniczne

Jak aktualizujesz tematy zgłoszeń? Ile operacji wykonujesz na bazie i ile danych
trafia do PHP? Jakie ograniczenia widzisz przy milionie zgłoszeń w jednym zespole?

## Jak sprawdzić

Polecenia i oczekiwane wyniki.

## Znane ograniczenia

Co świadomie pominięto i co można rozwinąć.

## Checklista

- [ ] `composer test` przechodzi na MySQL 8.4.
- [ ] Raport działa z CLI i zwraca oczekiwany JSON.
- [ ] Dostarczone testy i dane startowe pozostały bez zmian.
```

W przeglądzie zwrócimy uwagę na spójność commitów, zakres zmian i uzasadnienie decyzji. Jeśli pojawią się uwagi, odpowiedz w odpowiednim wątku PR-a.
