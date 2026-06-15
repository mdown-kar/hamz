<?php
require_once __DIR__ . '/helpers.php';

// Export au format Excel (fichier .xls via tableau HTML — ouvrable par Excel/LibreOffice).
$search = trim((string)($_GET['q'] ?? ''));

$where = '';
$params = [];
if ($search !== '') {
    $where = ' WHERE nom LIKE :s OR prenom LIKE :s OR club_sportif LIKE :s ';
    $params[':s'] = '%' . $search . '%';
}

$stmt = db()->prepare('SELECT * FROM enfants' . $where . ' ORDER BY date_inscription DESC');
$stmt->execute($params);
$rows = $stmt->fetchAll();

$filename = 'inscriptions_' . date('Y-m-d') . '.xls';

header('Content-Type: application/vnd.ms-excel; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Pragma: no-cache');
header('Expires: 0');

// BOM UTF-8 pour les accents.
echo "\xEF\xBB\xBF";

$columns = [
    'code_enfant'            => 'Code',
    'nom'                    => 'Nom',
    'prenom'                 => 'Prénom',
    'date_naissance'         => 'Naissance',
    'sexe'                   => 'Sexe',
    'adresse'                => 'Adresse',
    'telephone'              => 'Téléphone',
    'type_sport'             => 'Sport',
    'club_sportif'           => 'Club',
    'niveau_scolaire'        => 'Niveau',
    'etablissement_scolaire' => 'Établissement',
    'moyenne_generale'       => 'Moyenne',
    'date_inscription'       => 'Date inscription',
];
?>
<table border="1">
    <thead>
        <tr>
            <?php foreach ($columns as $label): ?>
                <th><?= e($label) ?></th>
            <?php endforeach; ?>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($rows as $r): ?>
            <tr>
                <?php foreach ($columns as $key => $label): ?>
                    <td>
                        <?php
                        if ($key === 'sexe') {
                            echo ((int)$r['sexe'] === 1) ? 'Homme' : 'Femme';
                        } else {
                            echo e((string)($r[$key] ?? ''));
                        }
                        ?>
                    </td>
                <?php endforeach; ?>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
