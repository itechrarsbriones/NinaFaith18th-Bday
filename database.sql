-- Nina Faith 18th Birthday — The 18s
-- Import in phpMyAdmin (Import tab) or: mysql -u root < database.sql

CREATE DATABASE IF NOT EXISTS ninafaith_debut
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ninafaith_debut;

DROP VIEW  IF EXISTS seating;
DROP TABLE IF EXISTS table_seats;
DROP TABLE IF EXISTS seating_tables;
DROP TABLE IF EXISTS segment_entries;
DROP TABLE IF EXISTS segments;
DROP TABLE IF EXISTS guests;

-- One row per person. guest_id is the primary key, so a person who
-- appears in several segments is stored only once.
CREATE TABLE guests (
  guest_id  INT UNSIGNED NOT NULL AUTO_INCREMENT,
  title     VARCHAR(10)  NULL,            -- Mr. / Ms. / Mrs. (NULL for nicknames)
  full_name VARCHAR(100) NOT NULL,
  PRIMARY KEY (guest_id)
) ENGINE=InnoDB;

-- The five "18s" segments.
CREATE TABLE segments (
  segment_id  TINYINT UNSIGNED NOT NULL,
  code        VARCHAR(20)  NOT NULL,
  title       VARCHAR(50)  NOT NULL,
  description VARCHAR(150) NULL,
  sort_order  TINYINT UNSIGNED NOT NULL,
  PRIMARY KEY (segment_id),
  UNIQUE KEY uq_segment_code (code)
) ENGINE=InnoDB;

-- Who is in which segment, and in what order.
-- Primary key (segment_id, position): each slot 1–18 holds one person.
-- Unique (segment_id, guest_id): a person can't be in the same segment twice.
CREATE TABLE segment_entries (
  segment_id TINYINT UNSIGNED NOT NULL,
  position   TINYINT UNSIGNED NOT NULL,
  guest_id   INT UNSIGNED     NOT NULL,
  song       VARCHAR(100)     NULL,
  PRIMARY KEY (segment_id, position),
  UNIQUE KEY uq_segment_guest (segment_id, guest_id),
  CONSTRAINT fk_entry_segment FOREIGN KEY (segment_id) REFERENCES segments (segment_id),
  CONSTRAINT fk_entry_guest   FOREIGN KEY (guest_id)   REFERENCES guests (guest_id),
  CONSTRAINT chk_position CHECK (position BETWEEN 1 AND 18)
) ENGINE=InnoDB;

-- Reception tables.
CREATE TABLE seating_tables (
  table_no TINYINT UNSIGNED NOT NULL,
  label    VARCHAR(50)      NOT NULL,
  PRIMARY KEY (table_no)
) ENGINE=InnoDB;

-- Who sits at which table. Unique guest_id: each person has exactly one seat.
CREATE TABLE table_seats (
  table_no TINYINT UNSIGNED NOT NULL,
  seat_no  TINYINT UNSIGNED NOT NULL,
  guest_id INT UNSIGNED     NOT NULL,
  PRIMARY KEY (table_no, seat_no),
  UNIQUE KEY uq_seat_guest (guest_id),
  CONSTRAINT fk_seat_table FOREIGN KEY (table_no) REFERENCES seating_tables (table_no),
  CONSTRAINT fk_seat_guest FOREIGN KEY (guest_id) REFERENCES guests (guest_id)
) ENGINE=InnoDB;

INSERT INTO segments (segment_id, code, title, description, sort_order) VALUES
  (1, 'roses',     '18 Roses',      'The gentlemen who will dance with the debutante',     1),
  (2, 'candles',   '18 Candles',    'The ladies who will light a candle and share a wish', 2),
  (3, 'bills',     '18 Bills', 'Blessings from our dear family and friends',          3),
  (4, 'treasures', '18 Treasures',  'Gifts to keep, from the ones who know her best',      4),
  (5, 'shots',     '18 Shots',      'A toast to the debutante',                            5);

INSERT INTO guests (guest_id, title, full_name) VALUES
  (1, 'Mr.',  'Thompson Jay Briones'),
  (2, 'Mr.',  'Addie Marc Villena'),
  (3, 'Mr.',  'Dave Villena'),
  (4, 'Mr.',  'Kyle Villena'),
  (5, 'Mr.',  'Elmer Villena'),
  (6, 'Mr.',  'John Aj Villarta'),
  (7, 'Mr.',  'Aj Versoza'),
  (8, 'Mr.',  'Garveen Cañedo'),
  (9, 'Mr.',  'Fritz Lykhaim Arquillano'),
  (10, 'Mr.',  'John Mark Engco'),
  (11, 'Mr.',  'Glenn John Concepcion'),
  (12, 'Mr.',  'Michael Briones'),
  (13, 'Mr.',  'Karl Gilbert Resma'),
  (14, 'Mr.',  'Jayjohn Genabe Villena'),
  (15, 'Mr.',  'Johnreb Briones'),
  (16, 'Mr.',  'Renato Briones Jr.'),
  (17, 'Mr.',  'Christian Dave Hernan'),
  (18, 'Mr.',  'Renato Briones Sr.'),
  (19, 'Ms.',  'Feyre Grace Briones'),
  (20, 'Mrs.', 'Aurea Clarette Briones'),
  (21, 'Ms.',  'Christine Briones'),
  (22, 'Ms.',  'Sherilyn Briones'),
  (23, 'Mrs.', 'Kimberly Briones'),
  (24, 'Ms.',  'Cathlyn Villondo'),
  (25, 'Ms.',  'Actrezah Dingal'),
  (26, 'Ms.',  'Ryzamae Jocson'),
  (27, 'Ms.',  'Layve Gem Escalante'),
  (28, 'Ms.',  'Jelliane Laspuña'),
  (29, 'Ms.',  'Kimberly Caralde'),
  (30, 'Ms.',  'Victoria Aldueso'),
  (31, 'Ms.',  'Kashieka Belarma'),
  (32, 'Ms.',  'Aileen Grace Pardillo'),
  (33, 'Ms.',  'Jamaica Reston'),
  (34, 'Ms.',  'Shanty Nudnud'),
  (35, 'Ms.',  'Edelweisse Tabanas'),
  (36, 'Ms.',  'Shae Marie Ocampo'),
  (37, NULL,   'Konsehal Ging2'),
  (38, NULL,   'Ate Armie Adlawan'),
  (39, NULL,   'Ma''am Fanie'),
  (40, NULL,   'Ate Joanna'),
  (41, NULL,   'Ate Gi2'),
  (42, NULL,   'Ate Lordee Repunte'),
  (43, NULL,   'Nang Trening'),
  (44, NULL,   'Ate Susan Nacua'),
  (45, NULL,   'Ma''am Susan Adlawan'),
  (46, NULL,   'Ma Susan Hernan'),
  (47, NULL,   'Te Laiza Hernan'),
  (48, NULL,   'Ate Pinky'),
  (49, NULL,   'Jonathan'),
  (50, 'Mr.',  'Ricah Jocson'),
  (51, 'Mrs.', 'Maria Dolores Deiparine'),
  (52, NULL,   'Ate Shem'),
  (53, 'Ms.',  'Hannah Jane Omasdang'),
  (54, 'Ms.',  'Mariahney Damaolao'),
  (55, 'Ms.',  'Layel Escalante'),
  (56, 'Ms.',  'Ryza Bacarisas'),
  (57, 'Ms.',  'Eliza Castillo'),
  (58, 'Ms.',  'Katrina Kate Pantuan'),
  (59, 'Ms.',  'Kimberly Villagracia'),
  (60, 'Ms.',  'Mariel'),
  (61, 'Ms.',  'Vaneza Flores'),
  (62, 'Ms.',  'Tamira Denise Ravelo'),
  (63, 'Ms.',  'Kassandra Deiparine'),
  (64, 'Ms.',  'Akihira Sellona'),
  (65, 'Ms.',  'Hannah'),
  (66, 'Ms.',  'Ikaika Adlawan'),
  (67, 'Ms.',  'Niña Marie Repunte'),
  (68, 'Ms.',  'Chezka Bacarisas'),
  (69, 'Ms.',  'Janna Mikaela Pardillo'),
  (70, 'Ms.',  'Sophie Canencia'),
  (71, 'Mr.',  'Duane Jocson'),
  (72, 'Ms.',  'Lila Fernandez'),
  (73, 'Mr.',  'Poyo'),
  (74, 'Ms.',  'Ashley Kate Tolentino'),
  (75, 'Mr.',  'Hutch'),
  (76, 'Mr.',  'Tamtam'),
  (77, 'Mr.',  'Emoy'),
  (78, 'Mr.',  'Joshua Cañada'),
  (79, 'Ms.',  'Twinkalet Ogabang'),
  (81, 'Ms.',  'Zyrenne Arago'),
  (82, 'Ms.',  'Yuri Nicole'),
  (83, 'Mr.',  'Marco'),
  (84, 'Mrs.', 'Babyluz Briones'),
  (85, 'Ms.',  'Ruthesa Abangan'),
  (86, 'Ms.',  'Amariah Margarett Repunte'),
  (87, 'Ms.',  'Lyka'),
  (88, 'Ms.',  'Elyzza Marie Pardillo'),
  (89, 'Mr.',  'Matthew Unabia'),
  (90, 'Mr.',  'Arniel Briones'),
  (91, 'Ms.',  'Charlene Briones'),
  (92, 'Ms.',  'Arlene Briones'),
  (93, 'Mrs.', 'Linda Briones'),
  (94, 'Mr.',  'Arnold Briones'),
  (95, 'Mr.',  'Allan Briones'),
  (96, 'Ms.',  'Myca Briones'),
  (97, 'Ms.',  'Lara'),
  (98, 'Ms.',  'Maxene'),
  (99, 'Mr.',  'Mike'),
  (100, 'Mr.', 'Beltran Villanueva'),
  (101, 'Mr.', 'Jun'),
  (102, 'Ms.', 'Connie Alinsornorin'),
  (103, 'Ms.', 'Camile Alinsornorin'),
  (104, 'Mrs.', 'Melissa Campo'),
  (105, 'Ms.', 'Trexie Ann Gonzales'),
  (106, NULL,  'Niña Faith Briones'),
  (107, 'Ms.', 'Sybelle Leyson');

INSERT INTO segment_entries (segment_id, position, guest_id, song) VALUES
  -- 1: 18 Roses
  (1, 1, 1, NULL), (1, 2, 2, NULL), (1, 3, 3, NULL), (1, 4, 4, NULL),
  (1, 5, 5, NULL), (1, 6, 6, NULL), (1, 7, 7, NULL), (1, 8, 8, NULL),
  (1, 9, 9, NULL), (1, 10, 10, NULL), (1, 11, 11, NULL), (1, 12, 12, NULL),
  (1, 13, 13, NULL), (1, 14, 14, NULL), (1, 15, 15, NULL), (1, 16, 16, NULL),
  (1, 17, 17, 'Lover'),
  (1, 18, 18, 'Everything I Own'),
  -- 2: 18 Candles
  (2, 1, 19, NULL), (2, 2, 20, NULL), (2, 3, 21, NULL), (2, 4, 22, NULL),
  (2, 5, 23, NULL), (2, 6, 24, NULL), (2, 7, 25, NULL), (2, 8, 26, NULL),
  (2, 9, 27, NULL), (2, 10, 28, NULL), (2, 11, 29, NULL), (2, 12, 30, NULL),
  (2, 13, 31, NULL), (2, 14, 32, NULL), (2, 15, 33, NULL), (2, 16, 34, NULL),
  (2, 17, 35, NULL), (2, 18, 36, NULL),
  -- 3: 18 Bills (16 so far — positions 17 and 18 still open)
  (3, 1, 37, NULL), (3, 2, 38, NULL), (3, 3, 39, NULL), (3, 4, 40, NULL),
  (3, 5, 41, NULL), (3, 6, 42, NULL), (3, 7, 43, NULL), (3, 8, 44, NULL),
  (3, 9, 45, NULL), (3, 10, 46, NULL), (3, 11, 47, NULL), (3, 12, 48, NULL),
  (3, 13, 49, NULL), (3, 14, 50, NULL), (3, 15, 51, NULL), (3, 16, 52, NULL),
  -- 4: 18 Treasures
  (4, 1, 53, NULL), (4, 2, 54, NULL), (4, 3, 55, NULL), (4, 4, 56, NULL),
  (4, 5, 57, NULL), (4, 6, 58, NULL), (4, 7, 59, NULL), (4, 8, 60, NULL),
  (4, 9, 61, NULL), (4, 10, 62, NULL), (4, 11, 63, NULL), (4, 12, 64, NULL),
  (4, 13, 65, NULL), (4, 14, 66, NULL), (4, 15, 67, NULL), (4, 16, 68, NULL),
  (4, 17, 69, NULL), (4, 18, 70, NULL),
  -- 5: 18 Shots (24, 27, 28, 55, 57, 63 are people already listed above)
  (5, 1, 55, NULL), (5, 2, 71, NULL), (5, 3, 72, NULL), (5, 4, 73, NULL),
  (5, 5, 74, NULL), (5, 6, 24, NULL), (5, 7, 75, NULL), (5, 8, 76, NULL),
  (5, 9, 77, NULL), (5, 10, 28, NULL), (5, 11, 78, NULL), (5, 12, 79, NULL),
  (5, 13, 27, NULL), (5, 14, 81, NULL), (5, 15, 82, NULL), (5, 16, 57, NULL),
  (5, 17, 63, NULL), (5, 18, 83, NULL);

INSERT INTO seating_tables (table_no, label) VALUES
  (1, 'Table 1'),
  (2, 'Table 2'),
  (3, 'Table 3'),
  (4, 'Table 4'),
  (5, 'Table 5'),
  (6, 'Table 6'),
  (7, 'Table 7'),
  (8, 'Table 8'),
  (9, 'Table 9');

INSERT INTO table_seats (table_no, seat_no, guest_id) VALUES
  -- Table 1 (13)
  (1, 1, 18), (1, 2, 84), (1, 3, 15), (1, 4, 20), (1, 5, 16), (1, 6, 23),
  (1, 7, 1), (1, 8, 19), (1, 9, 22), (1, 10, 21), (1, 11, 85), (1, 12, 14),
  (1, 13, 106),
  -- Table 2 (13)
  (2, 1, 17), (2, 2, 50), (2, 3, 32), (2, 4, 69), (2, 5, 88), (2, 6, 28),
  (2, 7, 78), (2, 8, 24), (2, 9, 34), (2, 10, 11), (2, 11, 26), (2, 12, 33),
  (2, 13, 77),
  -- Table 3 (12)
  (3, 1, 36), (3, 2, 35), (3, 3, 31), (3, 4, 57), (3, 5, 30), (3, 6, 29),
  (3, 7, 62), (3, 8, 61), (3, 9, 53), (3, 10, 68), (3, 11, 56), (3, 12, 59),
  -- Table 4 (13)
  (4, 1, 2), (4, 2, 5), (4, 3, 3), (4, 4, 4), (4, 5, 6), (4, 6, 49),
  (4, 7, 7), (4, 8, 13), (4, 9, 12), (4, 10, 60), (4, 11, 41), (4, 12, 52),
  (4, 13, 37),
  -- Table 5 (12)
  (5, 1, 71), (5, 2, 42), (5, 3, 86), (5, 4, 47), (5, 5, 87), (5, 6, 10),
  (5, 7, 67), (5, 8, 46), (5, 9, 39), (5, 10, 45), (5, 11, 43), (5, 12, 44),
  -- Table 6 (14)
  (6, 1, 54), (6, 2, 79), (6, 3, 55), (6, 4, 27), (6, 5, 64), (6, 6, 8),
  (6, 7, 63), (6, 8, 25), (6, 9, 9), (6, 10, 75), (6, 11, 70), (6, 12, 82),
  (6, 13, 76), (6, 14, 73),
  -- Table 7 (11)
  (7, 1, 38), (7, 2, 40), (7, 3, 48), (7, 4, 65), (7, 5, 58), (7, 6, 66),
  (7, 7, 89), (7, 8, 83), (7, 9, 74), (7, 10, 81), (7, 11, 72),
  -- Table 8 (13)
  (8, 1, 51), (8, 2, 95), (8, 3, 96), (8, 4, 97), (8, 5, 91), (8, 6, 92),
  (8, 7, 93), (8, 8, 94), (8, 9, 90),
  (8, 10, 98), (8, 11, 99), (8, 12, 100), (8, 13, 101),
  -- Table 9 (5)
  (9, 1, 102), (9, 2, 103), (9, 3, 104), (9, 4, 105), (9, 5, 107);

-- Handy view: the full program in order.
CREATE OR REPLACE VIEW program AS
SELECT s.sort_order, s.title AS segment, e.position, g.guest_id,
       CONCAT_WS(' ', g.title, g.full_name) AS name, e.song
FROM segment_entries e
JOIN segments s ON s.segment_id = e.segment_id
JOIN guests   g ON g.guest_id   = e.guest_id
ORDER BY s.sort_order, e.position;

-- Handy view: who sits where.
CREATE OR REPLACE VIEW seating AS
SELECT t.table_no, t.label, ts.seat_no, g.guest_id,
       CONCAT_WS(' ', g.title, g.full_name) AS name
FROM table_seats ts
JOIN seating_tables t ON t.table_no = ts.table_no
JOIN guests         g ON g.guest_id = ts.guest_id
ORDER BY t.table_no, ts.seat_no;
