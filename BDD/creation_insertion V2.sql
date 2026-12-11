
DROP DATABASE IF EXISTS Musicode_21_9;
CREATE DATABASE Musicode_21_9;
USE Musicode_21_9;

CREATE TABLE UTILISATEUR(
   mail_util VARCHAR(50),
   nom_util VARCHAR(50) NOT NULL,
   mdp_util VARCHAR(255) NOT NULL,
   PRIMARY KEY(mail_util)
);

CREATE TABLE MUSIQUE(
   id_mus INT NOT NULL AUTO_INCREMENT,
   nom_mus VARCHAR(50) NOT NULL,
   aut_mus VARCHAR(50) NOT NULL,
   dur_mus BIGINT NOT NULL,
   alb_mus VARCHAR(50),
   PRIMARY KEY(id_mus)
);

CREATE TABLE BIBLIOTHEQUE(
   mail_util VARCHAR(50),
   id_mus INT,
   note INT,
   PRIMARY KEY(mail_util, id_mus),
   FOREIGN KEY(mail_util) REFERENCES UTILISATEUR(mail_util),
   FOREIGN KEY(id_mus) REFERENCES MUSIQUE(id_mus)
);

-- 1. Utilisateurs
INSERT INTO UTILISATEUR (mail_util, nom_util, mdp_util) VALUES
('camille.dupont@example.fr', 'Camille Dupont', '$2y$10$K4xAx87GyeiLbRE8aSnpwOYuxeYHIdn.HWLyVFa0nSKT97EZVQJVC'),
('lucas.martin@example.fr', 'Lucas Martin', 'hash_mdp_lucas_02'),
('ines.benali@example.fr', 'Inès Benali', 'hash_mdp_ines_03'),
('thomas.leroy@example.fr', 'Thomas Leroy', 'hash_mdp_thomas_04'),
('chloe.moreau@example.fr', 'Chloé Moreau', 'hash_mdp_chloe_05');

-- 2. Musiques
-- Les identifiants sont générés automatiquement par MySQL
INSERT INTO MUSIQUE (nom_mus, aut_mus, dur_mus, alb_mus) VALUES
('Midnight City', 'M83', 243, 'Hurry Up, We''re Dreaming'),
('Intro', 'The xx', 127, 'xx'),
('Breathe Deeper', 'Tame Impala', 372, 'The Slow Rush'),
('Dernière danse', 'Indila', 213, 'Mini World'),
('Get Lucky', 'Daft Punk', 249, 'Random Access Memories'),
('Levitating', 'Dua Lipa', 203, 'Future Nostalgia'),
('Avant de partir', 'SDM', 184, NULL),
('Bohemian Rhapsody', 'Queen', 354, 'A Night at the Opera');

-- 3. Bibliothèque
-- Les identifiants correspondent à l'ordre d'insertion des musiques
INSERT INTO BIBLIOTHEQUE (mail_util, id_mus, note) VALUES
('camille.dupont@example.fr', 1, 5),
('camille.dupont@example.fr', 2, 4),
('camille.dupont@example.fr', 5, 5),
('lucas.martin@example.fr', 3, 5),
('lucas.martin@example.fr', 8, 4),
('ines.benali@example.fr', 4, 5),
('ines.benali@example.fr', 6, NULL),
('thomas.leroy@example.fr', 5, 3),
('thomas.leroy@example.fr', 7, 4),
('chloe.moreau@example.fr', 1, 4),
('chloe.moreau@example.fr', 2, 5),
('chloe.moreau@example.fr', 3, NULL);
