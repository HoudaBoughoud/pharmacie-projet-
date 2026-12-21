<?php
require_once __DIR__ . '/includes/auth.php';
verifierRole(['administrateur']);

require_once __DIR__ . '/config/connexion.php';

// Nettoyage des suppressions datant de plus de 7 jours
$pdo->exec("
    DELETE FROM historique_suppression
    WHERE date_suppression < NOW() - INTERVAL 7 DAY
");

// Récupération de l'historique
$stmt = $pdo->query("
    SELECT *
    FROM historique_suppression
    ORDER BY date_suppression DESC
");

$suppressions = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Historique des suppressions</title>

    <link rel="stylesheet" href="<?= htmlspecialchars(APP_BASE, ENT_QUOTES, 'UTF-8') ?>/assets/css/style.css?v=3">

    <style>
        .contenu {
            margin-left: 250px;
            padding: 30px;
        }

        .table-container {
            overflow-x: auto;
            background: white;
            padding: 15px;
            border-radius: 10px;
            margin-top: 20px;
        }

        .contenu table {
            width: 100%;
            border-collapse: collapse;
            min-width: 800px;
        }

        .contenu th,
        .contenu td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }

        .contenu th {
            background: #eaf1f8;
        }

        @media (max-width: 768px) {
            .contenu {
                margin-left: 0;
                padding: 15px;
            }
        }
    </style>
</head>

<body>

<?php require_once __DIR__ . '/includes/sidebar.php'; ?>

<div class="contenu">

    <h1>Historique des suppressions</h1>

    <p>Les archivages sont conservés pour la traçabilité.</p>

    <h3>Total : <?= count($suppressions) ?> suppressions</h3>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Médicament</th>
                    <th>Dosage</th>
                    <th>Prix (DH)</th>
                    <th>Quantité</th>
                    <th>Date de péremption</th>
                    <th>Date de suppression</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($suppressions as $s): ?>
                    <tr>
                        <td><?= htmlspecialchars($s['id_medicament'] ?? '') ?></td>
                        <td><?= htmlspecialchars($s['nom_medicament']) ?></td>
                        <td><?= htmlspecialchars($s['dosage'] ?? '') ?></td>
                        <td><?= number_format($s['prix'], 2, ',', ' ') ?></td>
                        <td><?= htmlspecialchars($s['quantite_stock']) ?></td>
                        <td><?= date('d/m/Y', strtotime($s['date_peremption'])) ?></td>
                        <td><?= date('d/m/Y H:i', strtotime($s['date_suppression'])) ?></td>
                    </tr>
                <?php endforeach; ?>

                <?php if (empty($suppressions)): ?>
                    <tr>
                        <td colspan="7">Aucune suppression enregistrée.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <p>
        <a href="<?= htmlspecialchars(APP_BASE, ENT_QUOTES, 'UTF-8') ?>/medicaments/liste.php">
            Retour à la liste des médicaments
        </a>
    </p>

</div>

</body>
</html>
