CREATE DATABASE IF NOT EXISTS animedb CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE animedb;

CREATE TABLE IF NOT EXISTS anime (
    id       INT AUTO_INCREMENT PRIMARY KEY,
    title    VARCHAR(255) NOT NULL,
    studio   VARCHAR(255) NOT NULL,
    year     INT          NOT NULL,
    genre    VARCHAR(100) NOT NULL,
    episodes INT          NOT NULL
);

INSERT INTO anime (title, studio, year, genre, episodes) VALUES
('Наруто',                      'Pierrot',        2002, 'Сёнэн',       720),
('Атака титанов',               'Wit Studio',     2013, 'Экшн',         87),
('Стальной алхимик: Brotherhood','Bones',          2009, 'Приключения',  64),
('Тетрадь смерти',              'Madhouse',       2006, 'Триллер',      37),
('Ван-Пис',                     'Toei Animation', 1999, 'Приключения', 1100);
