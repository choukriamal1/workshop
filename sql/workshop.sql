CREATE DATABASE workshop CHARACTER SET utf8mb4;
USE workshop;

CREATE TABLE formation(
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(60) NOT NULL UNIQUE
);

-- +------------+-------------+------+-----+---------+----------------+
-- | Field      | Type        | Null | Key | Default | Extra          |
-- +------------+-------------+------+-----+---------+----------------+
-- | id         | int         | NO   | PRI | NULL    | auto_increment |
-- | nom        | varchar(60) | NO   | UNI | NULL    |                |
-- | duree_mois | int         | YES  |     | NULL    |                |
-- +------------+-------------+------+-----+---------+----------------+

CREATE TABLE member(
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(60) NOT NULL,
    prenom VARCHAR(60) NOT NULL,
    email VARCHAR(60) NOT NULL UNIQUE,
    mot_passe VARCHAR(255) NOT NULL,
    date_member DATE NOT NULL DEFAULT (CURRENT_DATE),
    formation_id INT NOT NULL, 
    FOREIGN KEY (formation_id) REFERENCES formation(id) ON DELETE RESTRICT ON UPDATE CASCADE
);
-- +--------------+--------------+------+-----+-----------+-------------------+
-- | Field        | Type         | Null | Key | Default   | Extra             |
-- +--------------+--------------+------+-----+-----------+-------------------+
-- | id           | int          | NO   | PRI | NULL      | auto_increment    |
-- | nom          | varchar(60)  | NO   |     | NULL      |                   |
-- | prenom       | varchar(80)  | NO   |     | NULL      |                   |
-- | email        | varchar(60)  | NO   | UNI | NULL      |                   |
-- | mot_de_passe | varchar(255) | NO   |     | NULL      |                   |
-- | date_member  | date         | NO   |     | curdate() | DEFAULT_GENERATED |
-- | formation_id | int          | NO   | MUL | NULL      |                   |
-- +--------------+--------------+------+-----+-----------+-------------------+

CREATE TABLE historique(
    id INT PRIMARY KEY AUTO_INCREMENT,
    date_conex DATETIME NOT NULL DEFAULT (CURRENT_TIMESTAMP), 
    member_id INT NOT NULL,
    FOREIGN KEY (member_id) REFERENCES member(id) ON DELETE CASCADE ON UPDATE CASCADE
);
-- +------------+----------+------+-----+---------+-------------------+
-- | Field      | Type     | Null | Key | Default | Extra             |
-- +------------+----------+------+-----+---------+-------------------+
-- | id         | int      | NO   | PRI | NULL    | auto_increment    |
-- | date_conex | datetime | NO   |     | now()   | DEFAULT_GENERATED |
-- | member_id  | int      | NO   | MUL | NULL    |                   |
-- +------------+----------+------+-----+---------+-------------------+
ALTER TABLE member ADD telephone VARCHAR(60);
ALTER TABLE member MODIFY prenom VARCHAR(80) NOT NULL;
ALTER TABLE member RENAME COLUMN mot_passe TO mot_de_passe;
ALTER TABLE member DROP COLUMN telephone;

TRUNCATE TABLE historique;  

ALTER TABLE formation ADD duree_mois INT;
ALTER TABLE formation ADD CONSTRAINT chk_duree CHECK (duree_mois > 0);
ALTER TABLE formation DROP CHECK chk_duree;
ALTER TABLE historique DROP FOREIGN KEY historique_ibfk_1;
ALTER TABLE historique ADD FOREIGN KEY (member_id) REFERENCES member(id) ON DELETE CASCADE ON UPDATE CASCADE;



SHOW TABLES;
DESCRIBE member;

INSERT INTO formation(nom, duree_mois) VALUES 
('web', 6),
('data', 9),
('design', 4);

INSERT INTO member (nom, prenom, email, mot_de_passe, formation_id) VALUES
('Alami', 'Sami', 'sami@mail.com', 'hash1', (SELECT id FROM formation WHERE nom = 'Web')),
('Tazi', 'Nora', 'nora@mail.com', 'hash2', (SELECT id FROM formation WHERE nom = 'Web')),
('Rami', 'Adam', 'adam@mail.com', 'hash3', (SELECT id FROM formation WHERE nom = 'Data'));

INSERT INTO historique (member_id) VALUES (1), (1), (2);

SELECT * FROM member;
UPDATE member SET email="77777" WHERE id=1;

UPDATE member SET formation_id=3 WHERE id=2;

UPDATE formation SET duree_mois= duree_mois + 1 WHERE duree_mois<9;

SELECT * FROM member WHERE id=1;
DELETE from member WHERE id=1;

INSERT INTO formation (nom, duree_mois) VALUES ('Marketing', 3);

INSERT INTO member (nom, prenom, email, mot_de_passe, formation_id) VALUES
('Idrissi', 'Salma', 'salma@mail.com', 'hash4', 1),
('Berrada', 'Amine', 'amine@mail.com', 'hash5', 2),
('Saidi', 'Karim', 'karim@mail.com', 'hash6', 2);

INSERT INTO historique (member_id) VALUES
((SELECT id FROM member WHERE email = 'salma@mail.com')),
((SELECT id FROM member WHERE email = 'salma@mail.com')),
((SELECT id FROM member WHERE email = 'karim@mail.com'));

select * from formation;
-- +----+-----------+------------+
-- | id | nom       | duree_mois |
-- +----+-----------+------------+
-- |  1 | web       |          7 |
-- |  2 | data      |          9 |
-- |  3 | design    |          5 |
-- |  4 | Marketing |          3 |
-- +----+-----------+------------+

SELECT * FROM member;
-- +----+---------+--------+----------------+--------------+-------------+--------------+
-- | id | nom     | prenom | email          | mot_de_passe | date_member | formation_id |
-- +----+---------+--------+----------------+--------------+-------------+--------------+
-- |  2 | Tazi    | Nora   | nora@mail.com  | hash2        | 2026-12-29  |            3 |
-- |  3 | Rami    | Adam   | adam@mail.com  | hash3        | 2026-12-29  |            2 |
-- |  4 | Idrissi | Salma  | salma@mail.com | hash4        | 2026-12-29  |            1 |
-- |  5 | Berrada | Amine  | amine@mail.com | hash5        | 2026-12-29  |            2 |
-- |  6 | Saidi   | Karim  | karim@mail.com | hash6        | 2026-12-29  |            2 |
-- +----+---------+--------+----------------+--------------+-------------+--------------+

select * from historique;
-- +----+---------------------+-----------+
-- | id | date_conex          | member_id |
-- +----+---------------------+-----------+
-- |  3 | 2026-12-29 10:05:31 |         2 |
-- |  4 | 2026-12-29 10:05:31 |         4 |
-- |  5 | 2026-12-29 10:05:31 |         4 |
-- |  6 | 2026-12-29 10:05:31 |         6 |
-- +----+---------------------+-----------+

SELECT nom, prenom, email FROM member;

SELECT * FROM member WHERE formation_id=2;

SELECT * FROM formation where duree_mois BETWEen 4 and 8;

SELECT * FROM member WHERE nom LIKE '%a%';

SELECT * FROM member ORDER BY nom asc;

SELECT * FROM formation ORDER BY duree_mois DESC limit 2;

SELECT COUNT(*) as members from member;



SELECT formation_id, COUNT(*) as members from member GROUP BY formation_id;

SELECT formation_id, COUNT(*) as members from member group by formation_id having members >=2;

select 

select * from member where formation_id=(select id from formation where nom='data');

select GROUP BY
select * from historique where member_id=(select id from member where email="salma@mail.com");
