<?php
require_once __DIR__ . '/../includes/auth.php';
verifierRole(['pharmacien']);

require_once __DIR__ . '/../config/connexion.php';

$erreur = '';
$succes = '';

// Récupérer les médicaments
$medicaments = $pdo->query("
    SELECT id_medicament, nom, dosage, quantite_stock
    FROM medicament WHERE actif = 1
    ORDER BY nom
")->fetchAll(PDO::FETCH_ASSOC);

// Récupérer les services
$services = $pdo->query("
    SELECT id_service, nom
    FROM service
    ORDER BY nom
")->fetchAll(PDO::FETCH_ASSOC);

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id_medicament = $_POST['id_medicament'] ?? '';
    $id_service = $_POST['id_service'] ?? '';
    $quantite = $_POST['quantite'] ?? '';

    if (
        !ctype_digit((string)$id_medicament) ||
        !ctype_digit((string)$id_service) ||
        !ctype_digit((string)$quantite) ||
        (int)$id_medicament <= 0 ||
        (int)$id_service <= 0 ||
        (int)$quantite <= 0
    ) {
        $erreur = "Veuillez remplir correctement tous les champs.";
    } else {

        try {
            $pdo->beginTransaction();

            // Vérifier et verrouiller le médicament
            $stmt = $pdo->prepare("
                SELECT quantite_stock
                FROM medicament
                WHERE id_medicament = ? AND actif = 1
                FOR UPDATE
            ");
            $stmt->execute([(int)$id_medicament]);
            $medicament = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$medicament) {
                throw new Exception("Médicament introuvable.");
            }

            // Vérifier le service
            $stmt = $pdo->prepare("
                SELECT id_service
                FROM service
                WHERE id_service = ?
            ");
            $stmt->execute([(int)$id_service]);

            if (!$stmt->fetch()) {
                throw new Exception("Service introuvable.");
            }

            // Vérifier le stock disponible
            if ((int)$quantite > (int)$medicament['quantite_stock']) {
                throw new Exception(
                    "Stock insuffisant. Stock disponible : " .
                    $medicament['quantite_stock']
                );
            }

            // Diminuer le stock
            $stmt = $pdo->prepare("
                UPDATE medicament
                SET quantite_stock = quantite_stock - ?
                WHERE id_medicament = ?
            ");
            $stmt->execute([
                (int)$quantite,
                (int)$id_medicament
            ]);

            // Enregistrer le mouvement
            $stmt = $pdo->prepare("
                INSERT INTO mouvement_stock
                (type_mouvement, quantite, id_medicament, id_utilisateur, id_service)
                VALUES ('sortie', ?, ?, ?, ?)
            ");
            $stmt->execute([
                (int)$quantite,
                (int)$id_medicament,
                (int)$_SESSION['id_utilisateur'],
                (int)$id_service
            ]);

            $pdo->commit();

            $succes = "Sortie de stock enregistrée avec succès.";

            // Actualiser la liste des médicaments
            $medicaments = $pdo->query("
                SELECT id_medicament, nom, dosage, quantite_stock
                FROM medicament WHERE actif = 1
                ORDER BY nom
            ")->fetchAll(PDO::FETCH_ASSOC);

        } catch (Throwable $e) {

            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            $erreur = $e instanceof PDOException ? 'Sortie impossible. Réessayez.' : $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sortie de stock</title>

    <link rel="stylesheet" href="<?= htmlspecialchars(APP_BASE, ENT_QUOTES, 'UTF-8') ?>/assets/css/style.css?v=3">

    <style>
        .container {
            max-width: 750px;
            margin: 40px auto 40px 250px;
            padding: 30px;
            background: white;
            border-radius: 12px;
        }

        .container label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }

        .container select,
        .container input {
            width: 100%;
            padding: 11px;
            border: 1px solid #ccc;
            border-radius: 6px;
            box-sizing: border-box;
        }

        .container button {
            margin-top: 10px;
        }

        @media (max-width: 768px) {
            .container {
                margin: 20px;
                max-width: none;
            }
        }
    </style>
</head>

<body>

<?php require_once __DIR__ . '/../includes/sidebar.php'; ?>

<div class="container">

    <h1>Sortie de stock</h1>

    <p>Enregistrer la sortie de médicaments vers un service hospitalier.</p>

    <?php if ($succes): ?>
        <p style="color: green; font-weight: bold;">
            <?= htmlspecialchars($succes) ?>
        </p>
    <?php endif; ?>

    <?php if ($erreur): ?>
        <p style="color: red; font-weight: bold;">
            <?= htmlspecialchars($erreur) ?>
        </p>
    <?php endif; ?>

    <form method="POST">
<?= csrfField() ?>

        <label for="id_medicament">Médicament *</label>

        <select name="id_medicament" id="id_medicament" required>
            <option value="">-- Choisir un médicament --</option>

            <?php foreach ($medicaments as $med): ?>
                <option value="<?= $med['id_medicament'] ?>"
                    <?= (($_POST['id_medicament'] ?? '') == $med['id_medicament']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($med['nom']) ?>
                    (<?= htmlspecialchars($med['dosage'] ?? '') ?>)
                    - Stock actuel : <?= $med['quantite_stock'] ?>
                </option>
            <?php endforeach; ?>

        </select>

        <br><br>

        <label for="id_service">Service destinataire *</label>

        <select name="id_service" id="id_service" required>
            <option value="">-- Choisir un service --</option>

            <?php foreach ($services as $service): ?>
                <option value="<?= $service['id_service'] ?>"
                    <?= (($_POST['id_service'] ?? '') == $service['id_service']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($service['nom']) ?>
                </option>
            <?php endforeach; ?>

        </select>

        <br><br>

        <label for="quantite">Quantité à sortir *</label>

        <input
            type="number"
            name="quantite"
            id="quantite"
            min="1"
            required
            value="<?= htmlspecialchars($_POST['quantite'] ?? '') ?>"
        >

        <br><br>

        <button type="submit">Enregistrer la sortie</button>

    </form>

    <br>

    <a href="../medicaments/liste.php">Retour à la liste des médicaments</a>

</div>

</body>
</html>
