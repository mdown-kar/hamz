<?php
/**
 * Fonctions utilitaires : validation serveur et gestion des uploads.
 */

declare(strict_types=1);

require_once __DIR__ . '/config.php';

/**
 * Liste prédéfinie des types de sport (menu déroulant).
 *
 * @return string[]
 */
function sports_list(): array
{
    return ['Football', 'Basketball', 'Natation', 'Tennis', 'Athlétisme', 'Judo', 'Gymnastique', 'Handball'];
}

/**
 * Liste prédéfinie des clubs sportifs.
 *
 * @return string[]
 */
function clubs_list(): array
{
    return ['Club Atlas', 'Club Olympique', 'Club Étoile', 'Club Phénix', 'Club Avenir'];
}

/**
 * Liste prédéfinie des niveaux scolaires.
 *
 * @return string[]
 */
function niveaux_list(): array
{
    return ['Maternelle', 'Primaire', 'Collège', 'Lycée'];
}

/**
 * Valide les données du formulaire côté serveur.
 *
 * @param array<string,mixed> $data
 * @return array<int,string> Liste des erreurs (vide si valide).
 */
function validate_enfant(array $data, bool $isUpdate = false): array
{
    $errors = [];

    if (trim((string)($data['code_enfant'] ?? '')) === '') {
        $errors[] = 'Le code enfant est obligatoire.';
    } elseif (strlen((string)$data['code_enfant']) > 20) {
        $errors[] = 'Le code enfant ne doit pas dépasser 20 caractères.';
    }

    if (trim((string)($data['nom'] ?? '')) === '') {
        $errors[] = 'Le nom est obligatoire.';
    }

    if (trim((string)($data['prenom'] ?? '')) === '') {
        $errors[] = 'Le prénom est obligatoire.';
    }

    if (trim((string)($data['date_naissance'] ?? '')) === '') {
        $errors[] = 'La date de naissance est obligatoire.';
    } elseif (!strtotime((string)$data['date_naissance'])) {
        $errors[] = 'La date de naissance est invalide.';
    }

    if (!isset($data['sexe']) || !in_array((string)$data['sexe'], ['0', '1'], true)) {
        $errors[] = 'Le sexe est obligatoire.';
    }

    $tel = trim((string)($data['telephone'] ?? ''));
    if ($tel !== '' && !preg_match('/^[0-9+\s().-]{6,20}$/', $tel)) {
        $errors[] = 'Le numéro de téléphone est invalide.';
    }

    $moyenne = trim((string)($data['moyenne_generale'] ?? ''));
    if ($moyenne !== '') {
        if (!is_numeric($moyenne)) {
            $errors[] = 'La moyenne générale doit être un nombre.';
        } elseif ((float)$moyenne < 0 || (float)$moyenne > 20) {
            $errors[] = 'La moyenne générale doit être comprise entre 0 et 20.';
        }
    }

    return $errors;
}

/**
 * Gère l'upload d'un fichier de façon sécurisée.
 *
 * @param array<string,mixed> $file      Entrée $_FILES.
 * @param string[]            $allowed   Types MIME autorisés.
 * @param int                 $maxSize   Taille max en octets.
 * @param string[]            $extensions Extensions autorisées.
 * @param array<int,string>   $errors    Erreurs (passées par référence).
 * @return string|null Nom du fichier stocké, ou null.
 */
function handle_upload(array $file, array $allowed, int $maxSize, array $extensions, array &$errors): ?string
{
    if (!isset($file['error']) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        $errors[] = 'Erreur lors du téléversement du fichier.';
        return null;
    }

    if ($file['size'] > $maxSize) {
        $errors[] = sprintf('Fichier trop volumineux (max %d Mo).', (int)($maxSize / 1024 / 1024));
        return null;
    }

    // Vérification du vrai type MIME (pas seulement l'extension envoyée par le client).
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);
    if (!in_array($mime, $allowed, true)) {
        $errors[] = 'Type de fichier non autorisé.';
        return null;
    }

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $extensions, true)) {
        $errors[] = 'Extension de fichier non autorisée.';
        return null;
    }

    if (!is_dir(UPLOAD_DIR)) {
        mkdir(UPLOAD_DIR, 0755, true);
    }

    // Nom de fichier aléatoire pour éviter les collisions et l'exécution de scripts.
    $safeName = bin2hex(random_bytes(16)) . '.' . $ext;
    $dest = UPLOAD_DIR . $safeName;

    if (!move_uploaded_file($file['tmp_name'], $dest)) {
        $errors[] = 'Impossible d\'enregistrer le fichier téléversé.';
        return null;
    }

    return $safeName;
}

/**
 * Supprime un fichier d'upload s'il existe.
 */
function delete_upload(?string $filename): void
{
    if ($filename && is_file(UPLOAD_DIR . $filename)) {
        @unlink(UPLOAD_DIR . $filename);
    }
}
