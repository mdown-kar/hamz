-- Base de données pour la gestion des inscriptions des enfants.
-- Compatible MySQL 5.7+ / 8.0+

CREATE DATABASE IF NOT EXISTS centre_inscriptions
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE centre_inscriptions;

CREATE TABLE IF NOT EXISTS enfants (
    code_enfant            VARCHAR(20)   NOT NULL,
    nom                    VARCHAR(100)  NOT NULL,
    prenom                 VARCHAR(100)  NOT NULL,
    date_naissance         DATE          NOT NULL,
    sexe                   BOOLEAN       NOT NULL,            -- 1 = homme, 0 = femme
    adresse                TEXT,
    telephone              VARCHAR(20),
    type_sport             VARCHAR(50),
    club_sportif           VARCHAR(100),
    niveau_scolaire        VARCHAR(50),
    etablissement_scolaire VARCHAR(100),
    moyenne_generale       DECIMAL(5,2),
    photo                  VARCHAR(255),
    fichier_pdf_1          VARCHAR(255),
    fichier_pdf_2          VARCHAR(255),
    date_inscription       DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (code_enfant)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
