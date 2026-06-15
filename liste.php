<?php
require_once __DIR__ . '/helpers.php';

session_start();
$success = $_SESSION['success'] ?? null;
unset($_SESSION['success']);

// --- Recherche ---
$search = trim((string)($_GET['q'] ?? ''));

// --- Tri (liste blanche pour éviter l'injection SQL dans ORDER BY) ---
$sortable = [
    'code_enfant', 'nom', 'prenom', 'date_naissance',
    'type_sport', 'club_sportif', 'niveau_scolaire', 'date_inscription',
];
$sort = in_array($_GET['sort'] ?? '', $sortable, true) ? $_GET['sort'] : 'date_inscription';
$dir  = ($_GET['dir'] ?? 'desc') === 'asc' ? 'ASC' : 'DESC';

// --- Pagination ---
$perPage = 10;
$page = max(1, (int)($_GET['page'] ?? 1));
$offset = ($page - 1) * $perPage;

// --- Filtre recherche (nom ou club sportif) ---
$where = '';
$params = [];
if ($search !== '') {
    $where = ' WHERE nom LIKE :s OR prenom LIKE :s OR club_sportif LIKE :s ';
    $params[':s'] = '%' . $search . '%';
}

// Total pour la pagination.
$countStmt = db()->prepare('SELECT COUNT(*) FROM enfants' . $where);
$countStmt->execute($params);
$total = (int)$countStmt->fetchColumn();
$totalPages = max(1, (int)ceil($total / $perPage));

// Données de la page courante.
$sql = "SELECT * FROM enfants{$where} ORDER BY {$sort} {$dir} LIMIT :limit OFFSET :offset";
$stmt = db()->prepare($sql);
foreach ($params as $k => $v) {
    $stmt->bindValue($k, $v, PDO::PARAM_STR);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$enfants = $stmt->fetchAll();

/**
 * Construit une URL en conservant les paramètres courants.
 *
 * @param array<string,mixed> $overrides
 */
function build_url(array $overrides): string
{
    $params = array_merge($_GET, $overrides);
    return 'liste.php?' . http_build_query($params);
}

/**
 * En-tête de colonne triable.
 */
function sort_link(string $column, string $label, string $currentSort, string $dir): string
{
    $newDir = ($currentSort === $column && strtoupper($dir) === 'ASC') ? 'desc' : 'asc';
    $arrow = '';
    if ($currentSort === $column) {
        $arrow = strtoupper($dir) === 'ASC' ? ' ▲' : ' ▼';
    }
    return '<a href="' . e(build_url(['sort' => $column, 'dir' => $newDir, 'page' => 1])) . '">'
        . e($label) . $arrow . '</a>';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des inscriptions</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="topbar">
    <h1>🏅 Centre Sportif &amp; Scolaire des Enfants</h1>
    <nav>
        <a href="index.php">Nouvelle inscription</a>
        <a href="liste.php" class="active">Liste des inscriptions</a>
    </nav>
</header>

<section class="hero hero-sm">
    <img src="assets/img/hero.svg" alt="Enfants qui font du sport">
    <div class="hero-text">
        <h2>Nos petits champions 🏆</h2>
        <p>Liste des enfants inscrits au centre.</p>
    </div>
</section>

<main class="container">
    <h2>Liste des inscriptions <span class="badge"><?= $total ?></span></h2>

    <?php if ($success): ?>
        <div class="alert alert-success"><?= e($success) ?></div>
    <?php endif; ?>

    <div class="toolbar">
        <form action="liste.php" method="get" class="search-form">
            <input type="text" name="q" value="<?= e($search) ?>" placeholder="Rechercher par nom ou club...">
            <input type="hidden" name="sort" value="<?= e($sort) ?>">
            <input type="hidden" name="dir" value="<?= strtolower($dir) === 'asc' ? 'asc' : 'desc' ?>">
            <button type="submit" class="btn btn-primary">Rechercher</button>
            <?php if ($search !== ''): ?>
                <a href="liste.php" class="btn">Réinitialiser</a>
            <?php endif; ?>
        </form>

        <a href="export_excel.php?<?= e(http_build_query(['q' => $search])) ?>" class="btn btn-success">
            Exporter en Excel
        </a>
    </div>

    <div class="table-wrapper">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Photo</th>
                    <th><?= sort_link('code_enfant', 'Code', $sort, $dir) ?></th>
                    <th><?= sort_link('nom', 'Nom', $sort, $dir) ?></th>
                    <th><?= sort_link('prenom', 'Prénom', $sort, $dir) ?></th>
                    <th><?= sort_link('date_naissance', 'Naissance', $sort, $dir) ?></th>
                    <th>Sexe</th>
                    <th>Téléphone</th>
                    <th><?= sort_link('type_sport', 'Sport', $sort, $dir) ?></th>
                    <th><?= sort_link('club_sportif', 'Club', $sort, $dir) ?></th>
                    <th><?= sort_link('niveau_scolaire', 'Niveau', $sort, $dir) ?></th>
                    <th>Moyenne</th>
                    <th>Documents</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!$enfants): ?>
                    <tr><td colspan="13" class="empty">Aucune inscription trouvée.</td></tr>
                <?php else: ?>
                    <?php foreach ($enfants as $enf): ?>
                        <tr>
                            <td>
                                <?php if ($enf['photo']): ?>
                                    <img class="thumb" src="<?= e(UPLOAD_URL . $enf['photo']) ?>" alt="photo">
                                <?php else: ?>
                                    <span class="no-photo">—</span>
                                <?php endif; ?>
                            </td>
                            <td><?= e($enf['code_enfant']) ?></td>
                            <td><?= e($enf['nom']) ?></td>
                            <td><?= e($enf['prenom']) ?></td>
                            <td><?= e($enf['date_naissance']) ?></td>
                            <td><?= ((int)$enf['sexe'] === 1) ? 'Homme' : 'Femme' ?></td>
                            <td><?= e($enf['telephone']) ?></td>
                            <td><?= e($enf['type_sport']) ?></td>
                            <td><?= e($enf['club_sportif']) ?></td>
                            <td><?= e($enf['niveau_scolaire']) ?></td>
                            <td><?= e($enf['moyenne_generale']) ?></td>
                            <td class="docs">
                                <?php if ($enf['fichier_pdf_1']): ?>
                                    <a href="<?= e(UPLOAD_URL . $enf['fichier_pdf_1']) ?>" target="_blank">PDF 1</a>
                                <?php endif; ?>
                                <?php if ($enf['fichier_pdf_2']): ?>
                                    <a href="<?= e(UPLOAD_URL . $enf['fichier_pdf_2']) ?>" target="_blank">PDF 2</a>
                                <?php endif; ?>
                            </td>
                            <td class="row-actions">
                                <a href="modifier.php?code=<?= e(urlencode($enf['code_enfant'])) ?>" class="btn btn-sm">Modifier</a>
                                <a href="supprimer.php?code=<?= e(urlencode($enf['code_enfant'])) ?>"
                                   class="btn btn-sm btn-danger"
                                   onclick="return confirm('Supprimer cette inscription ?');">Supprimer</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php if ($totalPages > 1): ?>
        <nav class="pagination">
            <?php if ($page > 1): ?>
                <a href="<?= e(build_url(['page' => $page - 1])) ?>" class="btn btn-sm">« Précédent</a>
            <?php endif; ?>

            <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                <a href="<?= e(build_url(['page' => $p])) ?>"
                   class="btn btn-sm <?= $p === $page ? 'btn-primary' : '' ?>"><?= $p ?></a>
            <?php endfor; ?>

            <?php if ($page < $totalPages): ?>
                <a href="<?= e(build_url(['page' => $page + 1])) ?>" class="btn btn-sm">Suivant »</a>
            <?php endif; ?>
        </nav>
    <?php endif; ?>
</main>
</body>
</html>
