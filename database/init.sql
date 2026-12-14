SET NAMES utf8mb4;

CREATE TABLE teams (
    id INT PRIMARY KEY,
    name VARCHAR(100) NOT NULL
);

CREATE TABLE agents (
    id INT PRIMARY KEY,
    name VARCHAR(100) NOT NULL
);

CREATE TABLE tickets (
    id INT PRIMARY KEY,
    subject VARCHAR(150) NOT NULL,
    team_id INT NULL,
    agent_id INT NULL,
    category_id INT NOT NULL,
    priority VARCHAR(10) NOT NULL,
    FOREIGN KEY (team_id) REFERENCES teams(id),
    FOREIGN KEY (agent_id) REFERENCES agents(id)
);

INSERT INTO teams (id, name) VALUES (10, 'Wsparcie techniczne'), (20, 'Rozliczenia');
INSERT INTO agents (id, name) VALUES (100, 'Alicja Łuczak'), (200, 'Michał Żak');

INSERT INTO tickets (id, subject, team_id, agent_id, category_id, priority) VALUES
    (101, 'Żądanie kopii faktury', 20, NULL, 21, 'normal'),
    (102, 'ŁĄCZE nie działa', 10, 100, 13, 'high'),
    (103, 'Źle naliczona opłata', 20, 200, 21, 'low'),
    (104, 'Nowe konto użytkownika', NULL, 100, 12, 'high'),
    (105, 'Lista kont do odblokowania', 10, NULL, 12, 'high'),
    (106, 'Zmiana danych rozliczeniowych', 20, 100, 20, 'normal'),
    (107, 'Cło naliczone błędnie', 20, 200, 21, 'low'),
    (108, 'Ćwiczenie procedury odzyskiwania dostępu', 10, 100, 12, 'normal');
