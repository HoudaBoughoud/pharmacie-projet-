# Pharmacie hospitalière

Application pédagogique de gestion administrative du stock. PHP 8+, PDO MySQL, HTML, CSS, JavaScript et MySQL/MariaDB.

## Mise en ligne

1. Créer un hébergement compatible PHP 8+ et MySQL/MariaDB avec HTTPS.
2. Créer une base vide dans le panneau de l’hébergeur. Sélectionner cette base dans phpMyAdmin et importer database.sql.
3. Pour une démonstration uniquement, importer ensuite demo.sql. Les comptes sont admin@demo.test et pharmacien@demo.test. Leur mot de passe initial est DemoStock2026! Les modifier depuis l’administration avant de rendre le site public.
4. Copier config/local.example.php vers config/local.php et renseigner les coordonnées MySQL de l’hébergeur. Les variables DB_HOST, DB_PORT, DB_NAME, DB_USER et DB_PASSWORD sont également prises en charge.
5. Envoyer le contenu du dossier dans la racine web du site, souvent www ou public_html. Vérifier que index.php se trouve dans cette racine. Le préfixe URL est détecté automatiquement. APP_BASE_PATH permet de le préciser si nécessaire.
6. Ouvrir l’adresse HTTPS du site. Vérifier la connexion et les pages du catalogue, des mouvements et des alertes.

Ne pas publier config/local.php ni une sauvegarde de la base. Les identifiants de démonstration sont publics. Désactiver l’affichage des erreurs PHP sur le serveur. Si le serveur ne prend pas en charge .htaccess, interdire l’accès HTTP aux fichiers SQL et au dossier config dans sa configuration.

## Installation locale

Avec XAMPP, placer le dossier dans htdocs, démarrer Apache et MySQL, créer une base vide et importer database.sql puis éventuellement demo.sql. Configurer config/local.php si la base ne porte pas le nom pharmacie_hospitaliere. Ouvrir http://localhost/Pharmacie_Hospitaliere/.

## Base existante

Sauvegarder la base avant d’exécuter migration.php en ligne de commande. Cette migration ajoute les colonnes et la vue nécessaires. Ne pas importer database.sql ou demo.sql dans une base déjà remplie.

## Fonctions

Catalogue, filtres, mouvements transactionnels, alertes, historique, tableau de bord et administration des comptes et référentiels. Les données de démonstration sont fictives. Les scripts requetes_metier.sql présentent les requêtes de contrôle.

## GitHub

Le dépôt peut contenir le code source et les scripts de démonstration. GitHub Pages ne prend pas en charge PHP et MySQL. Le site nécessite un hébergeur disposant de ces services. Le workflow GitHub vérifie la syntaxe PHP et JavaScript.
