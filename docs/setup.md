# Setup i uruchomienie

## 1. Sklonuj repozytorium

Po otrzymaniu dostępu sklonuj prywatne repozytorium zadania:

```sh
git clone https://github.com/bmxmale/recruitment-task-php.git
cd recruitment-task-php
```

Jeżeli do rekrutacji udostępniono Ci osobne repozytorium, użyj jego adresu zamiast powyższego. Nie publikuj kopii zadania w publicznym repozytorium.

## 2. Zainstaluj zależności

Potrzebujesz PHP 8.2 lub nowszego z rozszerzeniami `intl`, `pdo_mysql` i wymaganymi przez PHPUnit oraz Composera. Do uruchomienia dołączonej bazy potrzebujesz też Dockera z Compose v2.

```sh
composer install
```

## 3. Uruchom bazę i aplikację

```sh
docker compose up -d --wait db
php bin/console list
```

Compose uruchamia MySQL 8.4 na `127.0.0.1:33077` i przy pierwszym starcie inicjalizuje pusty wolumen skryptem [`database/init.sql`](../database/init.sql). Polecenie `list` pozwala sprawdzić, czy Symfony Console widzi komendę `tickets:report`, zanim jeszcze uzupełnisz rozwiązanie.

Jeśli w lokalnym wolumenie zostały wcześniejsze angielskie dane startowe, odtwórz bazę poleceniami `docker compose down -v` i `docker compose up -d --wait db`. Pierwsze polecenie usuwa dane z lokalnego wolumenu testowego.

Po implementacji wygeneruj raport:

```sh
php bin/console tickets:report
```

Jeżeli port `33077` jest zajęty, przed uruchomieniem bazy ustaw np. `export DB_PORT=33078`. Komendę i testy uruchamiaj z tego samego terminala, żeby PHP użyło tego samego portu.

Możesz też użyć własnej instancji MySQL 8.4. Zaimportuj `database/init.sql` do pustej bazy testowej z kodowaniem `utf8mb4`. Połączenie ustawisz przez `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER` i `DB_PASSWORD`. Domyślne dane Compose to baza i użytkownik `support` oraz hasło `local-support-password`.

## 4. Uruchom testy

```sh
composer test       # wszystkie testy; wymaga uruchomionego MySQL
composer test:unit  # tylko jednostkowe; bez MySQL
```

W szkielecie część testów celowo nie przechodzi, dopóki nie uzupełnisz miejsc `TODO`. Testy integracyjne korzystają z prawdziwej bazy i nie są pomijane, jeśli połączenie jest niedostępne.

## 5. Zatrzymaj bazę

`docker compose down` zatrzymuje bazę, zachowując dane. Użyj `docker compose down -v` tylko wtedy, gdy chcesz usunąć dane **tej lokalnej bazy testowej** i odtworzyć je przy następnym starcie.

Sposób oddania zadania opisuje [workflow](workflow.md).
