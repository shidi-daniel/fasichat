-- =====================================================
-- FasiChat Classroom - Base de données
-- SGBD : MySQL / MariaDB (XAMPP)
-- Import : phpMyAdmin > Importer > fasichat.sql
-- =====================================================

DROP DATABASE IF EXISTS fasichat;
CREATE DATABASE fasichat CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE fasichat;

-- ---------- PROMOTIONS ----------
CREATE TABLE promotions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    libelle VARCHAR(100) NOT NULL UNIQUE,
    annee_academique VARCHAR(20) NOT NULL
) ENGINE=InnoDB;

-- ---------- COURS ----------
CREATE TABLE cours (
    id INT AUTO_INCREMENT PRIMARY KEY,
    intitule VARCHAR(150) NOT NULL,
    code VARCHAR(30) NOT NULL UNIQUE,
    promotion_id INT NOT NULL,
    FOREIGN KEY (promotion_id) REFERENCES promotions(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------- UTILISATEURS ----------
-- Stratégie : Single Table Inheritance via colonne 'role'
CREATE TABLE utilisateurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    matricule VARCHAR(50) NOT NULL UNIQUE,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL,
    role ENUM('etudiant','enseignant','assistant','doyen','vice_doyen','apparitaire') NOT NULL,
    promotion_id INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (promotion_id) REFERENCES promotions(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ---------- AFFECTATION ENSEIGNANT / ASSISTANT -> COURS ----------
CREATE TABLE affectations_cours (
    id INT AUTO_INCREMENT PRIMARY KEY,
    utilisateur_id INT NOT NULL,
    cours_id INT NOT NULL,
    UNIQUE KEY uniq_aff (utilisateur_id, cours_id),
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id) ON DELETE CASCADE,
    FOREIGN KEY (cours_id) REFERENCES cours(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------- MESSAGES ----------
CREATE TABLE messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    expediteur_id INT NOT NULL,
    destinataire_id INT NULL,       -- NULL si message public / mur
    cours_id INT NULL,              -- pour messages liés à un cours
    type ENUM('prive','public','mur','convocation') NOT NULL,
    contenu TEXT,
    type_contenu ENUM('texte','vocal','fichier') DEFAULT 'texte',
    fichier_id INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (expediteur_id) REFERENCES utilisateurs(id) ON DELETE CASCADE,
    FOREIGN KEY (destinataire_id) REFERENCES utilisateurs(id) ON DELETE CASCADE,
    FOREIGN KEY (cours_id) REFERENCES cours(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ---------- FICHIERS ----------
CREATE TABLE fichiers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom_original VARCHAR(255) NOT NULL,
    chemin VARCHAR(255) NOT NULL,
    mime VARCHAR(100) NOT NULL,
    taille INT NOT NULL,
    type ENUM('image','video','document','audio') NOT NULL,
    uploaded_by INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (uploaded_by) REFERENCES utilisateurs(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------- CONVOCATIONS ----------
CREATE TABLE convocations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    emetteur_id INT NOT NULL,
    objet VARCHAR(200) NOT NULL,
    date_reunion DATETIME NOT NULL,
    lieu VARCHAR(255) NOT NULL,
    message TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (emetteur_id) REFERENCES utilisateurs(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE convocation_destinataires (
    id INT AUTO_INCREMENT PRIMARY KEY,
    convocation_id INT NOT NULL,
    destinataire_id INT NOT NULL,
    lu TINYINT(1) DEFAULT 0,
    FOREIGN KEY (convocation_id) REFERENCES convocations(id) ON DELETE CASCADE,
    FOREIGN KEY (destinataire_id) REFERENCES utilisateurs(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------- VALVE (annonces officielles) ----------
CREATE TABLE valve_annonces (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(200) NOT NULL,
    contenu TEXT NOT NULL,
    date_publication TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    date_expiration DATE NULL,
    publie_par INT NOT NULL,
    FOREIGN KEY (publie_par) REFERENCES utilisateurs(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- =====================================================
-- DONNEES DE DEMONSTRATION
-- Mot de passe pour TOUS les comptes de test : "password"
-- Hash bcrypt généré avec password_hash('password', PASSWORD_DEFAULT)
-- =====================================================

INSERT INTO promotions (libelle, annee_academique) VALUES
('Licence 3 Info', '2025-2026'),
('Licence 2 Info', '2025-2026');

INSERT INTO cours (intitule, code, promotion_id) VALUES
('Programmation Web PHP', 'PHP301', 1),
('Base de données', 'BD301', 1),
('Algorithmique', 'ALGO201', 2);

-- Hash bcrypt valide pour le mot de passe "password" (compatible password_verify)
SET @pwd = '$2b$10$5.ciSN6/WCYM9daIMeLpa.KdE6BREgoq2fPC1H1kvPkBlVnqt8ZkS';

INSERT INTO utilisateurs (matricule, nom, prenom, email, mot_de_passe, role, promotion_id) VALUES
('DOY001', 'Kabore', 'Jean',     'doyen@fasichat.bf',     @pwd, 'doyen',      NULL),
('VDY001', 'Ouedraogo', 'Marie', 'vicedoyen@fasichat.bf', @pwd, 'vice_doyen', NULL),
('APP001', 'Sawadogo', 'Paul',   'apparitaire@fasichat.bf', @pwd, 'apparitaire', NULL),
('ENS001', 'Traore', 'Ali',      'enseignant@fasichat.bf',@pwd, 'enseignant', NULL),
('ENS002', 'Diallo', 'Fatou',    'enseignant2@fasichat.bf',@pwd,'enseignant', NULL),
('AST001', 'Compaore', 'Issa',   'assistant@fasichat.bf', @pwd, 'assistant',  NULL),
('ETU001', 'Zongo', 'Awa',       'etudiant@fasichat.bf',  @pwd, 'etudiant',   1),
('ETU002', 'Bamba', 'Moussa',    'etudiant2@fasichat.bf', @pwd, 'etudiant',   1),
('ETU003', 'Sankara', 'Aicha',   'etudiant3@fasichat.bf', @pwd, 'etudiant',   2);

-- Affectations
INSERT INTO affectations_cours (utilisateur_id, cours_id) VALUES
(4, 1), (4, 2), (5, 1), (6, 1), (6, 3);

-- Quelques annonces Valve
INSERT INTO valve_annonces (titre, contenu, publie_par) VALUES
('Rentrée académique', 'La rentrée officielle aura lieu le 1er octobre.', 3),
('Inscription pédagogique', 'Les inscriptions sont ouvertes jusqu''au 30/09.', 3);
