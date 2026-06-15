<?php
require_once __DIR__ . '/helpers.php';

session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$data = [
    'code_enfant'            => trim((string)($_POST['code_enfant'] ?? '')),
    'nom'                    => trim((string)($_POST['nom'] ?? '')),
    'prenom'                 => trim((string)($_POST['prenom'] ?? '')),
    'date_naissance'         => trim((string)($_POST['date_naissance'] ?? '')),
    'sexe'                   => (string)($_POST['sexe'] ?? ''),
    'adresse'                => trim((string)($_POST['adresse'] ?? '')),
    'telephone'              => trim((string)($_POST['telephone'] ?? '')),
    'type_sport'             => trim((string)($_POST['type_sport'] ?? '')),
    'club_sportif'           => trim((string)($_POST['club_sportif'] ?? '')),
    'niveau_scolaire'        => trim((string)($_POST['niveau_scolaire'] ?? '')),
    'etablissement_scolaire' => trim((string)($_POST['etablissement_scolaire'] ?? '')),
    'moyenne_generale'       => trim((string)($_POST['moyenne_generale'] ?? '')),
];

$errors = validate_enfant($data);

// Vérifier l'unicité du code enfant.
if (!$errors) {
    $stmt = db()->prepare('SELECT COUNT(*) FROM enfants WHERE code_enfant = ?');
    $stmt->execute([$data['code_enfant']]);
    if ((int)$stmt->fetchColumn() > 0) {
        $errors[] = 'Ce code enfant existe déjà.';
    }
}

// Uploads.
$photo = $pdf1 = $pdf2 = null;
if (!$errors) {
    $photo = handle_upload($_FILES['photo'] ?? [], ALLOWED_IMAGE_TYPES, MAX_IMAGE_SIZE, ['jpg', 'jpeg', 'png'], $errors);
    $pdf1  = handle_upload($_FILES['fichier_pdf_1'] ?? [], ALLOWED_PDF_TYPES, MAX_PDF_SIZE, ['pdf'], $errors);
    $pdf2  = handle_upload($_FILES['fichier_pdf_2'] ?? [], ALLOWED_PDF_TYPES, MAX_PDF_SIZE, ['pdf'], $errors);
}

if ($errors) {
    // Nettoyer les fichiers déjà uploadés en cas d'échec.
    delete_upload($photo);
    delete_upload($pdf1);
    delete_upload($pdf2);

    $_SESSION['errors'] = $errors;
    $_SESSION['old'] = $data;
    header('Location: index.php');
    exit;
}

$sql = 'INSERT INTO enfants
    (code_enfant, nom, prenom, date_naissance, sexe, adresse, telephone,
     type_sport, club_sportif, niveau_scolaire, etablissement_scolaire,
     moyenne_generale, photo, fichier_pdf_1, fichier_pdf_2, date_inscription)
    VALUES
    (:code_enfant, :nom, :prenom, :date_naissance, :sexe, :adresse, :telephone,
     :type_sport, :club_sportif, :niveau_scolaire, :etablissement_scolaire,
     :moyenne_generale, :photo, :fichier_pdf_1, :fichier_pdf_2, NOW())';

$stmt = db()->prepare($sql);
$stmt->execute([
    ':code_enfant'            => $data['code_enfant'],
    ':nom'                    => $data['nom'],
    ':prenom'                 => $data['prenom'],
    ':date_naissance'         => $data['date_naissance'],
    ':sexe'                   => (int)$data['sexe'],
    ':adresse'                => $data['adresse'] !== '' ? $data['adresse'] : null,
    ':telephone'              => $data['telephone'] !== '' ? $data['telephone'] : null,
    ':type_sport'             => $data['type_sport'] !== '' ? $data['type_sport'] : null,
    ':club_sportif'           => $data['club_sportif'] !== '' ? $data['club_sportif'] : null,
    ':niveau_scolaire'        => $data['niveau_scolaire'] !== '' ? $data['niveau_scolaire'] : null,
    ':etablissement_scolaire' => $data['etablissement_scolaire'] !== '' ? $data['etablissement_scolaire'] : null,
    ':moyenne_generale'       => $data['moyenne_generale'] !== '' ? $data['moyenne_generale'] : null,
    ':photo'                  => $photo,
    ':fichier_pdf_1'          => $pdf1,
    ':fichier_pdf_2'          => $pdf2,
]);

$_SESSION['success'] = 'Inscription enregistrée avec succès.';
header('Location: liste.php');
exit;
