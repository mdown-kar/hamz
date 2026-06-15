<?php
require_once __DIR__ . '/helpers.php';

session_start();

$code = (string)($_GET['code'] ?? '');
if ($code === '') {
    header('Location: liste.php');
    exit;
}

// Récupérer l'enfant.
$stmt = db()->prepare('SELECT * FROM enfants WHERE code_enfant = ?');
$stmt->execute([$code]);
$enf = $stmt->fetch();

if (!$enf) {
    $_SESSION['success'] = 'Inscription introuvable.';
    header('Location: liste.php');
    exit;
}

// Pré-remplir avec les anciennes valeurs en cas d'erreur de validation.
$old = $_SESSION['old'] ?? $enf;
$errors = $_SESSION['errors'] ?? [];
unset($_SESSION['old'], $_SESSION['errors']);

function val(string $key, array $src): string
{
    return e((string)($src[$key] ?? ''));
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier l'inscription</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="topbar">
    <h1>Centre Sportif &amp; Scolaire</h1>
    <nav>
        <a href="index.php">Nouvelle inscription</a>
        <a href="liste.php">Liste des inscriptions</a>
    </nav>
</header>

<main class="container">
    <h2>Modifier l'inscription</h2>

    <?php if ($errors): ?>
        <div class="alert alert-error">
            <ul>
                <?php foreach ($errors as $err): ?>
                    <li><?= e($err) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="update.php" method="post" enctype="multipart/form-data" id="enfantForm" novalidate>
        <input type="hidden" name="code_original" value="<?= e($enf['code_enfant']) ?>">

        <fieldset>
            <legend>Informations de l'enfant</legend>
            <div class="grid">
                <div class="field">
                    <label for="code_enfant">Code enfant <span class="req">*</span></label>
                    <input type="text" id="code_enfant" name="code_enfant" maxlength="20"
                           value="<?= val('code_enfant', $old) ?>" required>
                </div>

                <div class="field">
                    <label for="nom">Nom <span class="req">*</span></label>
                    <input type="text" id="nom" name="nom" maxlength="100" value="<?= val('nom', $old) ?>" required>
                </div>

                <div class="field">
                    <label for="prenom">Prénom <span class="req">*</span></label>
                    <input type="text" id="prenom" name="prenom" maxlength="100" value="<?= val('prenom', $old) ?>" required>
                </div>

                <div class="field">
                    <label for="date_naissance">Date de naissance <span class="req">*</span></label>
                    <input type="date" id="date_naissance" name="date_naissance"
                           value="<?= val('date_naissance', $old) ?>" required>
                </div>

                <div class="field">
                    <label for="sexe">Sexe <span class="req">*</span></label>
                    <select id="sexe" name="sexe" required>
                        <option value="1" <?= (string)($old['sexe'] ?? '') === '1' ? 'selected' : '' ?>>Homme</option>
                        <option value="0" <?= (string)($old['sexe'] ?? '') === '0' ? 'selected' : '' ?>>Femme</option>
                    </select>
                </div>

                <div class="field">
                    <label for="telephone">Téléphone</label>
                    <input type="text" id="telephone" name="telephone" maxlength="20" value="<?= val('telephone', $old) ?>">
                </div>

                <div class="field field-full">
                    <label for="adresse">Adresse</label>
                    <textarea id="adresse" name="adresse" rows="2"><?= val('adresse', $old) ?></textarea>
                </div>

                <div class="field">
                    <label for="type_sport">Type de sport</label>
                    <select id="type_sport" name="type_sport">
                        <option value="">-- Choisir --</option>
                        <?php foreach (sports_list() as $sport): ?>
                            <option value="<?= e($sport) ?>" <?= ($old['type_sport'] ?? '') === $sport ? 'selected' : '' ?>><?= e($sport) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="field">
                    <label for="club_sportif">Club sportif</label>
                    <select id="club_sportif" name="club_sportif">
                        <option value="">-- Choisir --</option>
                        <?php foreach (clubs_list() as $club): ?>
                            <option value="<?= e($club) ?>" <?= ($old['club_sportif'] ?? '') === $club ? 'selected' : '' ?>><?= e($club) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="field">
                    <label for="niveau_scolaire">Niveau scolaire</label>
                    <select id="niveau_scolaire" name="niveau_scolaire">
                        <option value="">-- Choisir --</option>
                        <?php foreach (niveaux_list() as $niveau): ?>
                            <option value="<?= e($niveau) ?>" <?= ($old['niveau_scolaire'] ?? '') === $niveau ? 'selected' : '' ?>><?= e($niveau) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="field">
                    <label for="etablissement_scolaire">Établissement scolaire</label>
                    <input type="text" id="etablissement_scolaire" name="etablissement_scolaire" maxlength="100"
                           value="<?= val('etablissement_scolaire', $old) ?>">
                </div>

                <div class="field">
                    <label for="moyenne_generale">Moyenne générale</label>
                    <input type="number" id="moyenne_generale" name="moyenne_generale" step="0.01" min="0" max="20"
                           value="<?= val('moyenne_generale', $old) ?>">
                </div>
            </div>
        </fieldset>

        <fieldset>
            <legend>Documents</legend>
            <div class="grid">
                <div class="field">
                    <label for="photo">Photo (laisser vide pour conserver l'actuelle)</label>
                    <input type="file" id="photo" name="photo" accept="image/jpeg,image/png">
                    <?php if ($enf['photo']): ?>
                        <img class="thumb-preview" src="<?= e(UPLOAD_URL . $enf['photo']) ?>" alt="photo actuelle">
                    <?php endif; ?>
                </div>

                <div class="field">
                    <label for="fichier_pdf_1">Bulletin scolaire (PDF)</label>
                    <input type="file" id="fichier_pdf_1" name="fichier_pdf_1" accept="application/pdf">
                    <?php if ($enf['fichier_pdf_1']): ?>
                        <a href="<?= e(UPLOAD_URL . $enf['fichier_pdf_1']) ?>" target="_blank">Fichier actuel</a>
                    <?php endif; ?>
                </div>

                <div class="field">
                    <label for="fichier_pdf_2">Certificat médical (PDF)</label>
                    <input type="file" id="fichier_pdf_2" name="fichier_pdf_2" accept="application/pdf">
                    <?php if ($enf['fichier_pdf_2']): ?>
                        <a href="<?= e(UPLOAD_URL . $enf['fichier_pdf_2']) ?>" target="_blank">Fichier actuel</a>
                    <?php endif; ?>
                </div>
            </div>
        </fieldset>

        <div class="actions">
            <button type="submit" class="btn btn-primary">Enregistrer les modifications</button>
            <a href="liste.php" class="btn">Annuler</a>
        </div>
    </form>
</main>

<script src="assets/js/validation.js"></script>
</body>
</html>
