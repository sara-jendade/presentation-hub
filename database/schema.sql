CREATE DATABASE IF NOT EXISTS veillehub;

USE veillehub;


CREATE TABLE formateurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE
);

INSERT INTO formateurs ( id, nom ,prenom , email)
VALUES ( '56' , 'boushaba' , 'soufiane' , 'soufianeboushaba@gmail.com'  )


CREATE TABLE apprenants (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    classe VARCHAR(50) DEFAULT 'A1'
);

-- INSERT INTO apprenants (nom, prenom, email)
-- VALUES ('Sara', 'Jendade', 'sarajendade@gmail.com');



CREATE TABLE sujets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(200) NOT NULL,
    categorie VARCHAR(50) NOT NULL,
    difficulte INT NOT NULL,
    descriptions TEXT,
    date_creation DATE DEFAULT (CURRENT_DATE),
    formateur_id INT NOT NULL,

    CONSTRAINT chk_categorie
        CHECK (categorie IN ('front', 'back', 'bdd', 'outils', 'soft_skills')),

    CONSTRAINT chk_difficulte
        CHECK (difficulte IN (1, 2, 3)),

    CONSTRAINT fk_sujets_formateurs
        FOREIGN KEY (formateur_id) REFERENCES formateurs(id)
);
 


CREATE TABLE presentations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    apprenant_id INT NOT NULL,
    sujet_id INT NOT NULL,
    date_presentation DATE NOT NULL,
    note DECIMAL(4,2),
    feedback TEXT,

    CONSTRAINT chk_note
        CHECK (note IS NULL OR note BETWEEN 0 AND 20),

    CONSTRAINT uq_apprenant_sujet
        UNIQUE (apprenant_id, sujet_id),

    CONSTRAINT fk_presentations_apprenants
        FOREIGN KEY (apprenant_id)
        REFERENCES apprenants(id)
        ON DELETE CASCADE,

    CONSTRAINT fk_presentations_sujets
        FOREIGN KEY (sujet_id)
        REFERENCES sujets(id)
        ON DELETE RESTRICT
);
