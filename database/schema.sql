CREATE TABLE utilisateurs (
    id SERIAL PRIMARY KEY,
    nom VARCHAR(50) NOT NULL,
    email VARCHAR(250) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL,
    date_inscription TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    is_banned BOOLEAN DEFAULT FALSE,
    is_active BOOLEAN DEFAULT FALSE,
    role_etulisateure VARCHAR(20) NOT NULL DEFAULT 'membre'
        CHECK (role_etulisateure IN ('membre', 'admin'))
);

CREATE TABLE atelier (
    id SERIAL PRIMARY KEY,
    titre VARCHAR(50) NOT NULL,
    description_atelier VARCHAR(250) NOT NULL,
    date_et_heure DATE NOT NULL,
    lieu VARCHAR(50) NOT NULL,
    nbr_places INTEGER NOT NULL,
    prix DECIMAL(10,2) DEFAULT 0 ,
    niveau VARCHAR(20) NOT NULL DEFAULT 'DEBUTANT'
        CHECK (niveau IN ('DEBUTANT', 'INTERMEDIAIRE', 'AVANCE')),
    utilisateur_id INTEGER NOT NULL,
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id)
        ON DELETE CASCADE
);

CREATE TABLE competance (
    id SERIAL PRIMARY KEY,
    nom VARCHAR(50) NOT NULL UNIQUE,
    domaine VARCHAR(250) NOT NULL
);

CREATE TABLE atelier_competence (
    atelier_id INTEGER NOT NULL,    
    competence_id INTEGER NOT NULL,
    PRIMARY KEY (atelier_id, competence_id),
    FOREIGN KEY (atelier_id) REFERENCES atelier(id)
        ON DELETE CASCADE,
    FOREIGN KEY (competence_id) REFERENCES competance(id)
        ON DELETE CASCADE
);