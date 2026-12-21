<?php
require_once __DIR__ . '/../includes/auth.php';
verifierRole(['administrateur']);
require_once __DIR__ . '/../config/connexion.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$stmt = $pdo->prepare('SELECT * FROM medicament WHERE id_medicament = ? AND actif = 1');
$stmt->execute([$id ?: 0]);
$medicament = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$medicament) {
    http_response_code(404);
    exit('Médicament introuvable.');
}
$erreur = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $pdo->beginTransaction();
        $stmt = $pdo->prepare('SELECT * FROM medicament WHERE id_medicament = ? AND actif = 1 FOR UPDATE');
        $stmt->execute([$id]);
        $m = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$m) throw new RuntimeException('Déjà archivé.');
        $stmt = $pdo->prepare('INSERT INTO historique_suppression
            (id_medicament, nom_medicament, dosage, prix, quantite_stock, date_peremption)
            VALUES (?, ?, ?, ?, ?, ?)');
        $stmt->execute([$id, $m['nom'], $m['dosage'], $m['prix'], $m['quantite_stock'], $m['date_peremption']]);
        $stmt = $pdo->prepare('UPDATE medicament SET actif = 0 WHERE id_medicament = ?');
        $stmt->execute([$id]);
        $pdo->commit();
        header('Location: liste.php?archive=1');
        exit;
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        $erreur = 'Archivage impossible. Réessayez.';
    }
}
?>
<!doctype html>
<html lang="fr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Archiver un médicament</title><link rel="stylesheet" href="../assets/css/style.css"><script src="<?= htmlspecialchars(APP_BASE, ENT_QUOTES, 'UTF-8') ?>/assets/js/script.js" defer></script></head>
<body><main class="container">
<h1>Archiver un médicament</h1>
<p>Le médicament disparaîtra du catalogue. Ses mouvements resteront dans l’historique.</p>
<p><strong><?= htmlspecialchars($medicament['nom']) ?></strong></p>
<?php if ($erreur): ?><p role="alert"><?= htmlspecialchars($erreur) ?></p><?php endif; ?>
<form method="post" data-confirm="Confirmer l’archivage de ce médicament ?">
<?= csrfField() ?><button type="submit">Confirmer l’archivage</button> <a href="liste.php">Annuler</a></form>
</main></body></html>
