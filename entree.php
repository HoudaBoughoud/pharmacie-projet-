<?php
require_once __DIR__ . '/../includes/auth.php';
verifierRole(['pharmacien']);

require_once __DIR__ . '/../config/connexion.php';

$fournisseurs = $pdo->query('SELECT id_fournisseur, nom FROM fournisseur ORDER BY nom')->fetchAll();
$erreur = '';
$succes = '';

// Récupérer les médicaments
$medicaments = $pdo->query(
    "SELECT id_medicament, nom, dosage, quantite_stock
     FROM medicament WHERE actif = 1
     ORDER BY nom"
)->fetchAll(PDO::FETCH_ASSOC);

// Enregistrer une entrée de stock
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id_medicament = $_POST['id_medicament'] ?? '';
    $quantite = $_POST['quantite'] ?? '';
    $id_fournisseur = $_POST['id_fournisseur'] ?? '';
    $date = $_POST['date_mouvement'] ?? '';
    $dateValide = DateTimeImmutable::createFromFormat('!Y-m-d', $date);
    $dateOk = $dateValide && $dateValide->format('Y-m-d') === $date && $date <= date('Y-m-d');

    if (
        !$dateOk || !ctype_digit((string)$id_fournisseur) || (int)$id_fournisseur <= 0 ||
        !ctype_digit((string)$id_medicament) ||
        !ctype_digit((string)$quantite) ||
        (int)$id_medicament <= 0 ||
        (int)$quantite <= 0
    ) {
        $erreur = "Veuillez sélectionner un médicament et saisir une quantité positive.";
    } else {
        try {
            $pdo->beginTransaction();

            // Vérifier le médicament et verrouiller sa ligne
            $stmt = $pdo->prepare(
                "SELECT id_medicament
                 FROM medicament
                 WHERE id_medicament = ? AND actif = 1
                 FOR UPDATE"
            );
            $stmt->execute([$id_medicament]);

            if (!$stmt->fetch()) {
                throw new Exception("Médicament introuvable.");
            }

            // Augmenter le stock
            $stmt = $pdo->prepare(
                "UPDATE medicament
                 SET quantite_stock = quantite_stock + ?
                 WHERE id_medicament = ?"
            );
            $stmt->execute([$quantite, $id_medicament]);

            // Enregistrer le mouvement
            $stmt = $pdo->prepare(
                "INSERT INTO mouvement_stock
                 (type_mouvement, quantite, id_medicament,
                  id_utilisateur, id_service, id_fournisseur, date_mouvement)
                 VALUES ('entree', ?, ?, ?, NULL, ?, ?)"
            );
            $stmt->execute([$quantite, $id_medicament, (int)$_SESSION['id_utilisateur'], $id_fournisseur, $date . ' ' . date('H:i:s')]);

            $pdo->commit();

            $succes = "Entrée de stock enregistrée avec succès.";

            // Actualiser la liste des médicaments
            $medicaments = $pdo->query(
                "SELECT id_medicament, nom, dosage, quantite_stock
                 FROM medicament WHERE actif = 1
                 ORDER BY nom"
            )->fetchAll(PDO::FETCH_ASSOC);

        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            $erreur = 'Entrée impossible. Vérifiez les données et réessayez.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Entrée de stock</title>

    <link rel="stylesheet" href="<?= htmlspecialchars(APP_BASE, ENT_QUOTES, 'UTF-8') ?>/assets/css/style.css?v=3">

    <style>
        .contenu {
            max-width: 650px;
            margin: 40px auto 40px 250px;
            padding: 25px;
            background: white;
            border-radius: 12px;
        }

        .groupe {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }

        select, input {
            width: 100%;
            padding: 11px;
            border: 1px solid #ccc;
            border-radius: 6px;
            box-sizing: border-box;
        }

        button {
            padding: 12px 20px;
            background: #218838;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        .succes {
            color: #218838;
            font-weight: bold;
        }

        .erreur {
            color: #c0392b;
            font-weight: bold;
        }

        @media (max-width: 768px) {
            .contenu {
                margin: 20px;
                max-width: none;
            }
        }
    </style>
</head>

<body>

<?php require_once __DIR__ . '/../includes/sidebar.php'; ?>

<div class="contenu">

    <h1>Entrée de stock</h1>

    <p>Enregistrer la réception de nouveaux médicaments.</p>

    <?php if ($succes): ?>
        <p class="succes"><?= htmlspecialchars($succes) ?></p>
    <?php endif; ?>

    <?php if ($erreur): ?>
        <p class="erreur"><?= htmlspecialchars($erreur) ?></p>
    <?php endif; ?>

    <form method="POST">
<?= csrfField() ?>

        <div class="groupe">
            <label for="id_medicament">Médicament *</label>

            <select name="id_medicament" id="id_medicament" required>
                <option value="">-- Choisir un médicament --</option>

                <?php foreach ($medicaments as $m): ?>
                    <option value="<?= $m['id_medicament'] ?>">
                        <?= htmlspecialchars($m['nom']) ?>
                        (<?= htmlspecialchars($m['dosage'] ?? '') ?>)
                        - Stock actuel : <?= $m['quantite_stock'] ?>
                    </option>
                <?php endforeach; ?>

            </select>
        </div>

        <div class="groupe">
            <label for="quantite">Quantité reçue *</label>

            <input
                type="number"
                name="quantite"
                id="quantite"
                min="1"
                required
                placeholder="Exemple : 50"
            >
        </div>

        <div class="groupe"><label for="fournisseur">Fournisseur *</label>
        <select name="id_fournisseur" id="fournisseur" required><option value="">Choisir</option>
        <?php foreach ($fournisseurs as $f): ?><option value="<?= (int)$f['id_fournisseur'] ?>"><?= htmlspecialchars($f['nom']) ?></option><?php endforeach; ?>
        </select></div>
        <div class="groupe"><label for="date_mouvement">Date de réception *</label>
        <input type="date" id="date_mouvement" name="date_mouvement" required max="<?= date('Y-m-d') ?>" value="<?= date('Y-m-d') ?>"></div>
        <button type="submit">Enregistrer l'entrée</button>

        <a href="../dashboard.php">Retour au tableau de bord</a>

    </form>

</div>

</body>
</html>
