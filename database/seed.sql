
-- ==========================================
-- SEED : BASE DE DONNEES ATELIERS
-- ==========================================

-- 1. UTILISATEURS
INSERT INTO utilisateurs
(nom, email, mot_de_passe, is_banned, is_active, role_etulisateure)
VALUES
('Admin', 'admin@gmail.com', '$2y$10$adminHashExample', FALSE, TRUE, 'admin'),
('Ahmed Benali', 'ahmed@gmail.com', '$2y$10$memberHashExample', FALSE, TRUE, 'membre'),
('Sara Alaoui', 'sara@gmail.com', '$2y$10$memberHashExample', FALSE, TRUE, 'membre'),
('Youssef Amrani', 'youssef@gmail.com', '$2y$10$memberHashExample', FALSE, TRUE, 'membre'),
('Fatima Zahra', 'fatima@gmail.com', '$2y$10$memberHashExample', FALSE, FALSE, 'membre');


-- 2. ATELIERS
INSERT INTO atelier
(titre, description_atelier, date_et_heure, lieu, nbr_places, prix, niveau, utilisateur_id)
VALUES
('HTML et CSS', 'Apprendre les bases du developpement web.', '2027-01-10', 'Tanger', 20, 0, 'DEBUTANT', 2),

('JavaScript', 'Decouvrir JavaScript et la manipulation du DOM.', '2027-01-15', 'Casablanca', 15, 100, 'DEBUTANT', 3),

('PHP et MySQL', 'Creer des applications web dynamiques.', '2027-01-20', 'Rabat', 20, 150, 'INTERMEDIAIRE', 2),

('React JS', 'Developper des interfaces modernes avec React.', '2027-01-25', 'Tanger', 12, 200, 'INTERMEDIAIRE', 3),

('Laravel', 'Developper une application avec Laravel.', '2027-02-01', 'Marrakech', 15, 250, 'AVANCE', 4),

('Python', 'Introduction a la programmation avec Python.', '2027-02-05', 'Agadir', 25, 0, 'DEBUTANT', 2),

('UI UX Design', 'Apprendre les principes du design UI UX.', '2027-02-10', 'Tanger', 18, 120, 'DEBUTANT', 4),

('Git et GitHub', 'Maitriser la gestion de versions avec Git.', '2027-02-15', 'Rabat', 20, 50, 'INTERMEDIAIRE', 3),

('Node.js', 'Creer des API REST avec Node.js.', '2027-02-20', 'Casablanca', 10, 180, 'AVANCE', 4),

('SQL et PostgreSQL', 'Apprendre a concevoir et gerer des bases de donnees.', '2027-02-25', 'Tanger', 15, 100, 'INTERMEDIAIRE', 2);


-- 3. COMPETENCES
INSERT INTO competance (nom, domaine)
VALUES
('HTML5', 'Developpement Web'),
('CSS3', 'Developpement Web'),
('JavaScript', 'Programmation'),
('PHP', 'Backend'),
('MySQL', 'Base de donnees'),
('React', 'Frontend'),
('Laravel', 'Backend'),
('Python', 'Programmation'),
('UI UX Design', 'Design'),
('Git', 'Outils de developpement');


-- 4. ATELIER_COMPETENCE
INSERT INTO atelier_competence (atelier_id, competence_id)
VALUES
-- HTML et CSS
(1, 1),
(1, 2),

-- JavaScript
(2, 3),

-- PHP et MySQL
(3, 4),
(3, 5),

-- React JS
(4, 3),
(4, 6),

-- Laravel
(5, 4),
(5, 5),
(5, 7),

-- Python
(6, 8),

-- UI UX Design
(7, 9),

-- Git et GitHub
(8, 10),

-- Node.js
(9, 3),

-- SQL et PostgreSQL
(10, 5);
