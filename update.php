<?php
require_once __DIR__ . '/helpers.php';

session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: liste.php');
    exit;
}

$codeOriginal = (string)($_POST['code_original'] ?? '');
if ($codeOriginal === '') {
    header('Location: liste.php');
    exit;
}

// Charger l'enregistrement existant.
$stmt = db()->prepare('SELECT * FROM enfants WHERE code_enfant = ?');
$stmt->execute([$codeOriginal]);
$current = $stmt->fetch();
if (!$current) {
    header('Location: liste.php');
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

$errors = validate_enfant($data, true);

// Si le code change, vérifier l'unicité.
if (!$errors && $data['code_enfant'] !== $codeOriginal) {
    $check = db()->prepare('SELECT COUNT(*) FROM enfants WHERE code_enfant = ?');
    $check->execute([$data['code_enfant']]);
    if ((int)$check->fetchColumn() > 0) {
        $errors[] = 'Ce code enfant existe déjà.';
    }
}

// Uploads (optionnels — conserver l'existant si vide).
$photo = $current['photo'];
$pdf1  = $current['fichier_pdf_1'];
$pdf2  = $current['fichier_pdf_2'];

if (!$errors) {
    $newPhoto = handle_upload($_FILES['photo'] ?? [], ALLOWED_IMAGE_TYPES, MAX_IMAGE_SIZE, ['jpg', 'jpeg', 'png'], $errors);
    $newPdf1  = handle_upload($_FILES['fichier_pdf_1'] ?? [], ALLOWED_PDF_TYPES, MAX_PDF_SIZE, ['pdf'], $errors);
    $newPdf2  = handle_upload($_FILES['fichier_pdf_2'] ?? [], ALLOWED_PDF_TYPES, MAX_PDF_SIZE, ['pdf'], $errors);

    if (!$errors) {
        if ($newPhoto) { delete_upload($current['photo']); $photo = $newPhoto; }
        if ($newPdf1)  { delete_upload($current['fichier_pdf_1']); $pdf1 = $newPdf1; }
        if ($newPdf2)  { delete_upload($current['fichier_pdf_2']); $pdf2 = $newPdf2; }
    } else {
        // Annuler les nouveaux uploads en cas d'erreur.
        delete_upload($newPhoto);
        delete_upload($newPdf1);
        delete_upload($newPdf2);
    }
}

if ($errors) {
    $_SESSION['errors'] = $errors;
    $_SESSION['old'] = $data;
    header('Location: modifier.php?code=' . urlencode($codeOriginal));
    exit;
}

$sql = 'UPDATE enfants SET
    code_enfant = :code_enfant,
    nom = :nom,
    prenom = :prenom,
    date_naissance = :date_naissance,
    sexe = :sexe,
    adresse = :adresse,
    telephone = :telephone,
    type_sport = :type_sport,
    club_sportif = :club_sportif,
    niveau_scolaire = :niveau_scolaire,
    etablissement_scolaire = :etablissement_scolaire,
    moyenne_generale = :moyenne_generale,
    photo = :photo,
    fichier_pdf_1 = :fichier_pdf_1,
    fichier_pdf_2 = :fichier_pdf_2
    WHERE code_enfant = :code_original';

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
    ':code_original'          => $codeOriginal,
]);

$_SESSION['success'] = 'Inscription modifiée avec succès.';
header('Location: liste.php');
exit;
