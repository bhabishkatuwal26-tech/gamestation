-- Game Station video game store database
-- How to use: open phpMyAdmin, click your database on the left,
-- go to the "Import" tab, choose this file and press "Import"
-- (or paste everything into the "SQL" tab and press "Go").
--
-- NOTE: importing again REBUILDS the store_games table (games added on the
-- site are replaced by the samples below). Admin and customer accounts are kept.
-- The table is called store_games (not games) so it can't clash with a
-- "games" table from another project in the same database.

-- Video games for sale
DROP TABLE IF EXISTS store_games;
CREATE TABLE store_games (
  game_id      INT AUTO_INCREMENT PRIMARY KEY,
  game_name    VARCHAR(150) NOT NULL,
  publisher    VARCHAR(50)  NOT NULL,
  description  TEXT,
  genre        VARCHAR(30)  NOT NULL,
  platform     VARCHAR(30)  NOT NULL,
  release_year SMALLINT     NOT NULL,
  price        DECIMAL(7,2) NOT NULL
);

-- Admin accounts (staff who can add, edit and delete games)
CREATE TABLE IF NOT EXISTS admins (
  admin_id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50)  NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL
);

-- Customer accounts (created on the Account page)
CREATE TABLE IF NOT EXISTS customers (
  customer_id INT AUTO_INCREMENT PRIMARY KEY,
  name        VARCHAR(100) NOT NULL,
  email       VARCHAR(150) NOT NULL UNIQUE,
  password    VARCHAR(255) NOT NULL
);

-- First admin account - username: admin   password: admin123
-- (stored as a PHP password_hash(); INSERT IGNORE skips it if it already exists)
INSERT IGNORE INTO admins (username, password) VALUES
('admin', '$2y$10$D4HmwTaAFtJOvctYQpdu/eFuTInxk6WF3fb.gxTkGn115k/kInzr2');

-- Sample games
INSERT INTO store_games (game_name, publisher, description, genre, platform, release_year, price) VALUES
('The Legend of Zelda: Tears of the Kingdom', 'Nintendo',     'Explore the skies and lands of Hyrule and build machines to solve puzzles your way.', 'Adventure', 'Nintendo Switch', 2023, 59.99),
('Pokemon Scarlet',                           'Nintendo',     'Catch, battle and trade Pokemon across an open-world region with friends.',          'RPG',       'Nintendo Switch', 2022, 49.99),
('Marvel''s Spider-Man 2',                    'Sony',         'Swing through New York as Peter Parker and Miles Morales against Venom.',            'Action',    'PlayStation 5',   2023, 69.99),
('Halo Infinite',                             'Microsoft',    'Master Chief returns in an open-world campaign plus free multiplayer.',              'Shooter',   'Xbox Series X',   2021, 39.99),
('Forza Horizon 5',                           'Microsoft',    'Race hundreds of cars across a huge open-world Mexico.',                            'Racing',    'Xbox Series X',   2021, 44.99),
('Age of Empires IV',                         'Microsoft',    'Lead historic civilisations to victory in real-time strategy battles.',             'Strategy',  'PC',              2021, 29.99),
('EA Sports FC 25',                           'EA',           'Build your Ultimate Team and play with the world''s top football clubs.',           'Sports',    'PlayStation 5',   2024, 69.99),
('Call of Duty: Black Ops 6',                 'Activision',   'A spy thriller campaign set in the early 90s, plus multiplayer and Zombies.',       'Shooter',   'PC',              2024, 69.99),
('Assassin''s Creed Shadows',                 'Ubisoft',      'Play as a shinobi and a samurai in feudal Japan.',                                  'Action',    'PC',              2025, 69.99),
('Grand Theft Auto V',                        'Rockstar',     'Three criminals, one city: the classic open-world crime story.',                    'Action',    'PC',              2013, 19.99),
('Street Fighter 6',                          'Capcom',       'Classic one-on-one fighting with a new World Tour story mode.',                     'Fighting',  'PlayStation 5',   2023, 39.99),
('Sonic Frontiers',                           'Sega',         'High-speed open-zone adventure across the mysterious Starfall Islands.',            'Adventure', 'Nintendo Switch', 2022, 29.99),
('Minecraft',                                 'Mojang',       'Mine, craft and build anything you can imagine, alone or with friends.',            'Adventure', 'Mobile',          2011,  6.99),
('Elden Ring',                                'Bandai Namco', 'A vast dark-fantasy open world full of brutal bosses and secrets.',                 'RPG',       'PC',              2022, 49.99),
('Tekken 8',                                  'Bandai Namco', 'The King of Iron Fist Tournament returns with aggressive new Heat combat.',         'Fighting',  'Xbox Series X',   2024, 59.99),
('Final Fantasy VII Rebirth',                 'Square Enix',  'Cloud and friends continue their journey beyond Midgar.',                           'RPG',       'PlayStation 5',   2024, 59.99);
