# Gestion des inscriptions — Centre Sportif & Scolaire

Application web PHP/MySQL pour gérer les inscriptions des enfants dans un centre
sportif et scolaire (cahier des charges fourni).

## Technologies

- **Back-end** : PHP 8+ (PDO, requêtes préparées)
- **Base de données** : MySQL
- **Front-end** : HTML5, CSS3, JavaScript

## Structure du projet

```
hamza/
├── index.php          # Formulaire d'inscription
├── save.php           # Traitement de l'inscription (INSERT)
├── liste.php          # Liste des enfants (tri, recherche, pagination)
├── modifier.php       # Formulaire de modification
├── update.php         # Traitement de la modification (UPDATE)
├── supprimer.php      # Suppression d'une inscription
├── export_excel.php   # Export Excel (.xls)
├── config.php         # Connexion BDD + constantes
├── helpers.php        # Validation serveur + gestion uploads
├── db.sql             # Script de création de la base
├── uploads/           # Photos et PDF (protégé par .htaccess)
└── assets/
    ├── css/style.css
    └── js/validation.js
```

## Installation

1. **Base de données** — importer le schéma :
   ```bash
   mysql -u root -p < db.sql
   ```
   (ou via phpMyAdmin : importer `db.sql`)

2. **Configuration** — adapter les identifiants dans `config.php` :
   ```php
   const DB_HOST = 'localhost';
   const DB_NAME = 'centre_inscriptions';
   const DB_USER = 'root';
   const DB_PASS = '';
   ```

3. **Serveur** — placer le dossier dans `htdocs` (XAMPP/WAMP) puis ouvrir :
   ```
   http://localhost/hamza/index.php
   ```

4. **Permissions** — vérifier que le dossier `uploads/` est accessible en écriture.

## Fonctionnalités

- Saisie d'une inscription avec upload photo (JPG/PNG) et 2 PDF
- Validation côté client (JS) **et** côté serveur (PHP)
- Liste en tableau : aperçu photo, liens PDF, modifier / supprimer
- Tri des colonnes, recherche par nom / prénom / club, pagination (10 / page)
- Export Excel de la liste

## Sécurité

- **Injections SQL** : PDO avec requêtes préparées partout ; `ORDER BY` via liste blanche.
- **Uploads** : vérification du vrai type MIME (`finfo`), taille max, extension,
  nom de fichier aléatoire, exécution PHP désactivée dans `uploads/` (`.htaccess`).
- **XSS** : échappement systématique avec `htmlspecialchars` (`e()`).
- **RGPD** : données personnelles limitées au nécessaire ; suppression possible.

## Notes

- L'export utilise un tableau HTML servi en `.xls` (ouvrable par Excel/LibreOffice).
  Pour un vrai `.xlsx`, intégrer la librairie PhpSpreadsheet.
- `.htaccess` du dossier `uploads/` est efficace sous Apache. Sous Nginx,
  appliquer une règle équivalente pour bloquer l'exécution de scripts.
