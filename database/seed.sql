USE veillehub;



-- Données déjà insérées dans la base de données.
-- Ne pas réexécuter les anciens INSERT pour éviter les doublons.

-- Formateurs : IDs 56 à 59
-- Apprenants : IDs 1 à 12
-- Sujets : IDs 41 à 50
-- Présentations : 15 enregistrements


INSERT INTO formateurs (nom, prenom, email) VALUES
('abid', 'abdeladim', 'abidabdeladim@gmail.com'),
('achraf', 'chaoub', 'achrafchaoub@gmail.com'),
('housni', 'ouchad', 'housniouchad@gmail.com');





INSERT INTO apprenants (nom, prenom, email, classe) VALUES
('Jendade', 'Sara', 'sjendade@gmail.com', 'A2'),
('saad', 'jdia', 'sjdia@gmail.com', 'A1'),
('aiman', 'rochd', 'arochd@gmail.com', 'A1'),
('mohamed', 'zoubir', 'mzoubir@gmail.com', 'A1'),
('abdo', 'mansir', 'amnsir@gmail.com', 'A1'),
('tariq', 'lghzal', 'tlghzal@gmail.com', 'A1'),
('hicham', 'hamoudi', 'hel-hamou@gmail.com', 'A1'),
('alaa', 'rakine', 'arakine@gmail.com', 'A1'),
('adam', 'rakine', 'radam@gmail.com', 'A1'),
('adam', 'jendade', 'ajendade@gmail.com', 'A1'),
('ahmed', 'elmountassir', 'amountassir@gmail.com', 'A1');




INSERT INTO sujets (titre, categorie, difficulte, description, formateur_id) VALUES
('Introduction HTML et CSS', 'front', 1, 'Les bases du HTML et CSS', 1),
('JavaScript DOM', 'front', 2, 'Manipulation du DOM avec JavaScript', 1),
('PHP Fondamentaux', 'back', 2, 'Les bases du développement PHP', 2),
('Introduction MySQL', 'bdd', 1, 'Découverte des bases de données SQL', 2),
('Git et GitHub', 'outils', 1, 'Gestion de versions avec Git', 3),
('API REST', 'back', 3, 'Création et utilisation des API REST', 2),
('Initiation à Figma', 'outils', 1, 'Découverte du design avec Figma', 3),
('Communication professionnelle', 'soft_skills', 1, 'Communication en équipe', 3),
('Docker pour débutants', 'outils', 2, 'Conteneurisation avec Docker', 2),
('Méthode Agile', 'soft_skills', 2, 'Introduction à la méthode Agile', 1);




INSERT INTO presentations
(apprenant_id, sujet_id, date_presentation, note, feedback) VALUES
(1, 1, '2026-12-15', 16.50, 'Très bonne présentation'),
(1, 2, '2026-12-16', 18.00, 'Excellent travail'),
(2, 1, '2026-12-16', 14.00, 'Bon travail'),
(2, 2, '2026-12-17', 15.50, 'Bonne maîtrise du DOM'),
(3, 2, '2026-12-17', 17.00, 'Très bien'),
(3, 3, '2026-12-18', NULL, 'En attente de correction'),
(4, 3, '2026-12-18', 13.00, 'Peut mieux faire'),
(4, 4, '2026-12-19', 16.00, 'Bonne compréhension'),
(5, 4, '2026-12-19', NULL, 'En attente de correction'),
(6, 3, '2026-12-19', 15.00, 'Bon travail'),
(7, 5, '2026-12-20', 18.50, 'Excellent'),
(8, 6, '2026-12-20', NULL, 'En attente de correction'),
(9, 7, '2026-12-20', 14.50, 'Présentation correcte'),
(10, 8, '2026-12-21', 17.50, 'Très bonne communication'),
(11, 4, '2026-12-21', 12.00, 'Des améliorations possibles');
