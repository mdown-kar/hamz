<?php
/**
 * Configuration et connexion à la base de données (PDO).
 * Sécurité : requêtes préparées pour éviter les injections SQL.
 */

declare(strict_types=1);

// Paramètres de connexion — à adapter selon votre environnement.
const DB_HOST = 'localhost';
const DB_NAME = 'centre_inscriptions';
const DB_USER = 'root';
const DB_PASS = '';
const DB_CHARSET = 'utf8mb4';

// Dossier d'upload (chemins relatifs au projet).
const UPLOAD_DIR = __DIR__ . '/uploads/';
const UPLOAD_URL = 'uploads/';

// Contraintes d'upload.
const MAX_IMAGE_SIZE = 2 * 1024 * 1024;  // 2 Mo
const MAX_PDF_SIZE   = 5 * 1024 * 1024;  // 5 Mo
const ALLOWED_IMAGE_TYPES = ['image/jpeg', 'image/png'];
const ALLOWED_PDF_TYPES   = ['application/pdf'];

/**
 * Retourne une instance PDO partagée.
 */
function db(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        $dsn = sprintf('mysql:host=%s;dbname=%s;charset=%s', DB_HOST, DB_NAME, DB_CHARSET);
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            http_response_code(500);
            exit('Erreur de connexion à la base de données : ' . htmlspecialchars($e->getMessage()));
        }
    }

    return $pdo;
}

/**
 * Échappe une valeur pour l'affichage HTML.
 */
function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}
