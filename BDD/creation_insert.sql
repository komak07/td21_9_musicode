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
   id_mus VARCHAR(50) NOT NULL AUTO_INCREMENT,
   nom_mus VARCHAR(50) NOT NULL,
   aut_mus VARCHAR(50) NOT NULL,
   dur_mus BIGINT NOT NULL,
   alb_mus VARCHAR(50),
   PRIMARY KEY(id_mus)
);

CREATE TABLE BIBLIOTHEQUE(
   mail_util VARCHAR(50),
   id_mus VARCHAR(50),
   note INT,
   id_bibl VARCHAR(50) NOT NULL,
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

-- 2. Musiques (dur_mus en secondes)
INSERT INTO MUSIQUE (id_mus, nom_mus, aut_mus, dur_mus, alb_mus) VALUES
('MUS01', 'Midnight City', 'M83', 243, 'Hurry Up, We''re Dreaming'),
('MUS02', 'Intro', 'The xx', 127, 'xx'),
('MUS03', 'Breathe Deeper', 'Tame Impala', 372, 'The Slow Rush'),
('MUS04', 'Dernière danse', 'Indila', 213, 'Mini World'),
('MUS05', 'Get Lucky', 'Daft Punk', 249, 'Random Access Memories'),
('MUS06', 'Levitating', 'Dua Lipa', 203, 'Future Nostalgia'),
('MUS07', 'Avant de partir', 'SDM', 184, NULL),
('MUS08', 'Bohemian Rhapsody', 'Queen', 354, 'A Night at the Opera');

-- 3. Bibliothèque (association utilisateur <-> musique + note optionnelle)
INSERT INTO BIBLIOTHEQUE (mail_util, id_mus, note, id_bibl) VALUES
('camille.dupont@example.fr', 'MUS01', 5, 'BIBL01'),
('camille.dupont@example.fr', 'MUS02', 4, 'BIBL02'),
('camille.dupont@example.fr', 'MUS05', 5, 'BIBL03'),
('lucas.martin@example.fr', 'MUS03', 5, 'BIBL04'),
('lucas.martin@example.fr', 'MUS08', 4, 'BIBL05'),
('ines.benali@example.fr', 'MUS04', 5, 'BIBL06'),
('ines.benali@example.fr', 'MUS06', NULL, 'BIBL07'),
('thomas.leroy@example.fr', 'MUS05', 3, 'BIBL08'),
('thomas.leroy@example.fr', 'MUS07', 4, 'BIBL09'),
('chloe.moreau@example.fr', 'MUS01', 4, 'BIBL10'),
('chloe.moreau@example.fr', 'MUS02', 5, 'BIBL11'),
('chloe.moreau@example.fr', 'MUS03', NULL, 'BIBL12');