-- Tabel voor de gebruikers die mogen inloggen.
-- Importeer dit bestand in phpMyAdmin (database: gamespark).

USE gamespark;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL          -- gehasht met password_hash(), nooit het echte wachtwoord
);

-- Account: gebruikersnaam "Liam", wachtwoord "12345678"
-- INSERT IGNORE: bestaat Liam al, dan wordt hij niet overschreven.
INSERT IGNORE INTO users (username, password) VALUES
    ('Liam', '$2y$12$dMJVZ2eY/UuWYo8bEKuCYOBmxn/7sj6A.diGCajIG6K1MDSo.tOSu');
