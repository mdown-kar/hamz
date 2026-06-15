<?php
require_once __DIR__ . '/helpers.php';

session_start();

$old    = $_SESSION['old']    ?? [];
$errors = $_SESSION['errors'] ?? [];
$success = $_SESSION['success'] ?? null;
unset($_SESSION['old'], $_SESSION['errors'], $_SESSION['success']);

/**
 * Valeur précédente d'un champ (après une erreur de validation).
 */
function old(string $key, array $old, string $default = ''): string
{
    return e((string)($old[$key] ?? $default));
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription d'un enfant</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="topbar">
    <h1>🏅 Centre Sportif &amp; Scolaire des Enfants</h1>
    <nav>
        <a href="index.php" class="active">Nouvelle inscription</a>
        <a href="liste.php">Liste des inscriptions</a>
    </nav>
</header>

<section class="hero">
    <img src="assets/img/hero.svg" alt="Enfants qui font du sport">
    <div class="hero-text">
        <h2>Inscris ton enfant au sport ! ⚽🏀</h2>
        <p>Football, basket, natation, judo… une place pour chaque champion.</p>
    </div>
</section>

<main class="container">
    <h2>Formulaire d'inscription</h2>

    <?php if ($success): ?>
        <div class="alert alert-success"><?= e($success) ?></div>
    <?php endif; ?>

    <?php if ($errors): ?>
        <div class="alert alert-error">
            <ul>
                <?php foreach ($errors as $err): ?>
                    <li><?= e($err) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="save.php" method="post" enctype="multipart/form-data" id="enfantForm" novalidate>
        <fieldset>
            <legend>Informations de l'enfant</legend>

            <div class="grid">
                <div class="field">
                    <label for="code_enfant">Code enfant <span class="req">*</span></label>
                    <input type="text" id="code_enfant" name="code_enfant" maxlength="20"
                           value="<?= old('code_enfant', $old) ?>" required>
                </div>

                <div class="field">
                    <label for="nom">Nom <span class="req">*</span></label>
                    <input type="text" id="nom" name="nom" maxlength="100"
                           value="<?= old('nom', $old) ?>" required>
                </div>

                <div class="field">
                    <label for="prenom">Prénom <span class="req">*</span></label>
                    <input type="text" id="prenom" name="prenom" maxlength="100"
                           value="<?= old('prenom', $old) ?>" required>
                </div>

                <div class="field">
                    <label for="date_naissance">Date de naissance <span class="req">*</span></label>
                    <input type="date" id="date_naissance" name="date_naissance"
                           value="<?= old('date_naissance', $old) ?>" required>
                </div>

                <div class="field">
                    <label for="sexe">Sexe <span class="req">*</span></label>
                    <select id="sexe" name="sexe" required>
                        <option value="">-- Choisir --</option>
                        <option value="1" <?= ($old['sexe'] ?? '') === '1' ? 'selected' : '' ?>>Homme</option>
                        <option value="0" <?= ($old['sexe'] ?? '') === '0' ? 'selected' : '' ?>>Femme</option>
                    </select>
                </div>

                <div class="field">
                    <label for="telephone">Téléphone</label>
                    <input type="text" id="telephone" name="telephone" maxlength="20"
                           value="<?= old('telephone', $old) ?>" placeholder="+212 6 00 00 00 00">
                </div>

                <div class="field field-full">
                    <label for="adresse">Adresse</label>
                    <textarea id="adresse" name="adresse" rows="2"><?= old('adresse', $old) ?></textarea>
                </div>

                <div class="field">
                    <label for="type_sport">Type de sport</label>
                    <select id="type_sport" name="type_sport">
                        <option value="">-- Choisir --</option>
                        <?php foreach (sports_list() as $sport): ?>
                            <option value="<?= e($sport) ?>" <?= ($old['type_sport'] ?? '') === $sport ? 'selected' : '' ?>>
                                <?= e($sport) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="field">
                    <label for="club_sportif">Club sportif</label>
                    <select id="club_sportif" name="club_sportif">
                        <option value="">-- Choisir --</option>
                        <?php foreach (clubs_list() as $club): ?>
                            <option value="<?= e($club) ?>" <?= ($old['club_sportif'] ?? '') === $club ? 'selected' : '' ?>>
                                <?= e($club) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="field">
                    <label for="niveau_scolaire">Niveau scolaire</label>
                    <select id="niveau_scolaire" name="niveau_scolaire">
                        <option value="">-- Choisir --</option>
                        <?php foreach (niveaux_list() as $niveau): ?>
                            <option value="<?= e($niveau) ?>" <?= ($old['niveau_scolaire'] ?? '') === $niveau ? 'selected' : '' ?>>
                                <?= e($niveau) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="field">
                    <label for="etablissement_scolaire">Établissement scolaire</label>
                    <input type="text" id="etablissement_scolaire" name="etablissement_scolaire" maxlength="100"
                           value="<?= old('etablissement_scolaire', $old) ?>">
                </div>

                <div class="field">
                    <label for="moyenne_generale">Moyenne générale</label>
                    <input type="number" id="moyenne_generale" name="moyenne_generale" step="0.01" min="0" max="20"
                           value="<?= old('moyenne_generale', $old) ?>">
                </div>
            </div>
        </fieldset>

        <fieldset>
            <legend>Documents</legend>
            <div class="grid">
                <div class="field">
                    <label for="photo">Photo (JPG, PNG — max 2 Mo)</label>
                    <input type="file" id="photo" name="photo" accept="image/jpeg,image/png">
                </div>

                <div class="field">
                    <label for="fichier_pdf_1">Bulletin scolaire (PDF — max 5 Mo)</label>
                    <input type="file" id="fichier_pdf_1" name="fichier_pdf_1" accept="application/pdf">
                </div>

                <div class="field">
                    <label for="fichier_pdf_2">Certificat médical (PDF — max 5 Mo)</label>
                    <input type="file" id="fichier_pdf_2" name="fichier_pdf_2" accept="application/pdf">
                </div>
            </div>
        </fieldset>

        <div class="actions">
            <button type="submit" class="btn btn-primary">Enregistrer l'inscription</button>
            <button type="reset" class="btn">Réinitialiser</button>
        </div>
    </form>
</main>

<script src="assets/js/validation.js"></script>
</body>
</html>
