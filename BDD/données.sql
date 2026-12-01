USE Musicode_21_9;

-- 1. Utilisateurs
INSERT INTO UTILISATEUR (mail_util, nom_util, mdp_util) VALUES
('camille.dupont@example.fr', 'Camille Dupont', 'hash_mdp_camille_01'),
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