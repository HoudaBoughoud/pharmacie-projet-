<?php
require_once __DIR__ . '/../includes/auth.php';
verifierConnexion();

require_once __DIR__ . '/../config/connexion.php';

// Récupérer le filtre choisi
$type = $_GET['type'] ?? 'tous';

$sql = "
    SELECT
        m.id_mouvement,
        m.type_mouvement,
        m.quantite,
        m.date_mouvement,
        med.nom AS nom_medicament,
        med.dosage,
        u.id_utilisateur, u.nom AS nom_utilisateur, f.nom AS nom_fournisseur,
        s.nom AS nom_service
    FROM mouvement_stock m
    INNER JOIN medicament med
        ON m.id_medicament = med.id_medicament
    INNER JOIN utilisateur u
        ON m.id_utilisateur = u.id_utilisateur
    LEFT JOIN fournisseur f ON m.id_fournisseur = f.id_fournisseur
    LEFT JOIN service s
        ON m.id_service = s.id_service
";

if ($type === 'entree' || $type === 'sortie') {
    $sql .= " WHERE m.type_mouvement = :type";
}

$sql .= " ORDER BY m.date_mouvement DESC, m.id_mouvement DESC";

$stmt = $pdo->prepare($sql);

if ($type === 'entree' || $type === 'sortie') {
    $stmt->execute(['type' => $type]);
} else {
    $stmt->execute();
}

$mouvements = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Calculer les statistiques
$totalEntrees = 0;
$totalSorties = 0;

foreach ($mouvements as $mouvement) {
    if ($mouvement['type_mouvement'] === 'entree') {
        $totalEntrees++;
    } else {
        $totalSorties++;
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historique des mouvements</title>

    <link rel="stylesheet" href="<?= htmlspecialchars(APP_BASE, ENT_QUOTES, 'UTF-8') ?>/assets/css/style.css?v=3">

    <style>
        .container {
            max-width: 1200px;
            margin: 30px 25px 30px 275px;
            padding: 25px;
            background: white;
            border-radius: 12px;
            overflow-x: auto;
        }

        .statistiques {
            display: flex;
            gap: 30px;
            flex-wrap: wrap;
            margin: 20px 0;
        }

        .statistiques p {
            background: #f3f6fa;
            padding: 15px;
            border-radius: 8px;
        }

        .filtre {
            margin: 20px 0;
        }

        .filtre select {
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        table {
            min-width: 850px;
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

    <h1>Historique des mouvements</h1>

    <p>Consulter toutes les entrées et sorties de médicaments.</p>

    <h3>Statistiques</h3>

    <div class="statistiques">

        <p>
            Total des mouvements affichés :
            <strong><?= count($mouvements) ?></strong>
        </p>

        <p>
            Entrées :
            <strong><?= $totalEntrees ?></strong>
        </p>

        <p>
            Sorties :
            <strong><?= $totalSorties ?></strong>
        </p>

    </div>

    <hr>

    <h3>Filtrer les mouvements</h3>

    <form method="GET" class="filtre">

        <label for="type">Type de mouvement :</label>

        <select name="type" id="type">
            <option value="tous" <?= $type === 'tous' ? 'selected' : '' ?>>
                Tous les mouvements
            </option>

            <option value="entree" <?= $type === 'entree' ? 'selected' : '' ?>>
                Entrées uniquement
            </option>

            <option value="sortie" <?= $type === 'sortie' ? 'selected' : '' ?>>
                Sorties uniquement
            </option>
        </select>

        <button type="submit">Filtrer</button>

    </form>

    <h3>Liste des mouvements</h3>

    <table border="1" cellpadding="10" cellspacing="0" width="100%">

        <thead>
            <tr>
                <th>ID</th>
                <th>Type</th>
                <th>Médicament</th>
                <th>Quantité</th>
                <th>Service / fournisseur</th>
                <th>Utilisateur</th>
                <th>Date</th>
            </tr>
        </thead>

        <tbody>

        <?php if (count($mouvements) > 0): ?>

            <?php foreach ($mouvements as $m): ?>

                <tr>
                    <td><?= (int)$m['id_mouvement'] ?></td>

                    <td>
                        <?php if ($m['type_mouvement'] === 'entree'): ?>
                            <span style="color:green;font-weight:bold;">
                                Entrée
                            </span>
                        <?php else: ?>
                            <span style="color:red;font-weight:bold;">
                                Sortie
                            </span>
                        <?php endif; ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($m['nom_medicament']) ?>
                        (<?= htmlspecialchars($m['dosage'] ?? '') ?>)
                    </td>

                    <td><?= (int)$m['quantite'] ?></td>

                    <td>
                        <?= htmlspecialchars($m['type_mouvement'] === 'entree' ? ($m['nom_fournisseur'] ?? 'Non spécifié') : ($m['nom_service'] ?? 'Non spécifié')) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($m['nom_utilisateur']) ?>
                    </td>

                    <td>
                        <?= date('d/m/Y H:i', strtotime($m['date_mouvement'])) ?>
                    </td>
                </tr>

            <?php endforeach; ?>

        <?php else: ?>

            <tr>
                <td colspan="7">
                    Aucun mouvement trouvé.
                </td>
            </tr>

        <?php endif; ?>

        </tbody>

    </table>

    <br>

    <?php if ($_SESSION['role'] === 'pharmacien'): ?>
    <a href="entree.php">Nouvelle entrée</a> |
    <a href="sortie.php">Nouvelle sortie</a> |
    <?php endif; ?>
    <a href="../medicaments/liste.php">Liste des médicaments</a>

</div>

</body>
</html>
