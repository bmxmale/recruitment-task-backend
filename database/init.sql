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

INSERT INTO teams (id, name) VALUES (10, 'Operations'), (20, 'Billing');
INSERT INTO agents (id, name) VALUES (100, 'Alex'), (200, 'Sam');

INSERT INTO tickets (id, subject, team_id, agent_id, category_id, priority) VALUES
    (101, 'Change plan', 20, NULL, 21, 'normal'),
    (102, 'Access denied', 10, 100, 13, 'high'),
    (103, 'Invoice copy', 20, 200, 21, 'low'),
    (104, 'New account', NULL, 100, 12, 'high'),
    (105, 'Reset password', 10, NULL, 12, 'high'),
    (106, 'Billing question', 20, 100, 20, 'normal');
