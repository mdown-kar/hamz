<?php
require_once __DIR__ . '/helpers.php';

session_start();

$code = (string)($_GET['code'] ?? '');
if ($code === '') {
    header('Location: liste.php');
    exit;
}

// Récupérer les fichiers associés pour les supprimer du disque.
$stmt = db()->prepare('SELECT photo, fichier_pdf_1, fichier_pdf_2 FROM enfants WHERE code_enfant = ?');
$stmt->execute([$code]);
$enf = $stmt->fetch();

if ($enf) {
    $del = db()->prepare('DELETE FROM enfants WHERE code_enfant = ?');
    $del->execute([$code]);

    delete_upload($enf['photo']);
    delete_upload($enf['fichier_pdf_1']);
    delete_upload($enf['fichier_pdf_2']);

    $_SESSION['success'] = 'Inscription supprimée.';
}

header('Location: liste.php');
exit;
