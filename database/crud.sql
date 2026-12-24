USE veille_hub;

-- 1 Ajouter un sujet

INSERT INTO sujets
(titre, categorie, difficulte, description, formateur_id)
VALUES
('Introduction a Python', 'back', 1, 'Les bases du langage Python', 56);




-- 2. Afficher tous les sujets
SELECT * FROM sujets;

-- 3.  Modifier un sujet
UPDATE sujets
SET difficulte = 2,
    description = 'Introduction aux bases de Python'
WHERE titre = 'Introduction a Python';

-- 4. Supprimer un sujet
DELETE FROM sujets
WHERE titre = 'Introduction a Python';


