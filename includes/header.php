<?php
// En-tête partagé des pages d’administration.
$pageTitle = $pageTitle ?? 'Pharmacie hospitalière';
?>
<!doctype html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
<link rel="stylesheet" href="<?= htmlspecialchars(APP_BASE, ENT_QUOTES, 'UTF-8') ?>/assets/css/style.css">
</head>
<body>
<?php require __DIR__ . '/sidebar.php'; ?>
