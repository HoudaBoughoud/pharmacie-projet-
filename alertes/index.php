<?php
require_once __DIR__ . '/../includes/auth.php';
verifierConnexion();

require_once __DIR__ . '/../config/connexion.php';

// Alertes de stock faible
$sqlStock = "SELECT nom, dosage, quantite_stock, seuil_alerte
             FROM medicament
             WHERE actif = 1 AND quantite_stock <= seuil_alerte
             ORDER BY quantite_stock ASC";

$stmtStock = $pdo->query($sqlStock);
$alertesStock = $stmtStock->fetchAll(PDO::FETCH_ASSOC);

// Alertes de péremption dans les 30 prochains jours
$sqlPeremption = "SELECT nom, dosage, date_peremption
                  FROM medicament
                  WHERE actif = 1 AND date_peremption <= DATE_ADD(CURDATE(), INTERVAL 30 DAY)
                  ORDER BY date_peremption ASC";

$stmtPeremption = $pdo->query($sqlPeremption);
$alertesPeremption = $stmtPeremption->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alertes - Pharmacie Hospitalière</title>

    <link rel="stylesheet" href="<?= htmlspecialchars(APP_BASE, ENT_QUOTES, 'UTF-8') ?>/assets/css/style.css?v=3">

    <style>
        .alertes-container {
            margin-left: 250px;
            padding: 30px;
        }

        .alerte-section {
            background: white;
            padding: 20px;
            margin-bottom: 25px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            overflow-x: auto;
        }

        .alerte-section h2 {
            margin-bottom: 18px;
        }

        .table-alertes {
            width: 100%;
            border-collapse: collapse;
        }

        .table-alertes th,
        .table-alertes td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }

        .table-alertes th {
            background: #f3f4f6;
        }

        .stock-critique {
            color: #dc2626;
            font-weight: bold;
        }

        .peremption-proche {
            color: #d97706;
            font-weight: bold;
        }

        .aucune-alerte {
            color: #15803d;
            padding: 12px 0;
        }

        @media (max-width: 768px) {
            .alertes-container {
                margin-left: 0;
                padding: 20px;
            }
        }
    </style>
</head>

<body>

<?php require_once __DIR__ . '/../includes/sidebar.php'; ?>

<div class="alertes-container">

    <h1>Gestion des alertes</h1>
    <p>Suivi des stocks faibles et des dates de péremption.</p>

    <section class="alerte-section">
        <h2>Alertes de stock faible</h2>

        <?php if (count($alertesStock) > 0): ?>
            <table class="table-alertes">
                <thead>
                    <tr>
                        <th>Médicament</th>
                        <th>Dosage</th>
                        <th>Stock actuel</th>
                        <th>Seuil d'alerte</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($alertesStock as $alerte): ?>
                        <tr>
                            <td><?= htmlspecialchars($alerte['nom']) ?></td>
                            <td><?= htmlspecialchars($alerte['dosage'] ?? '') ?></td>
                            <td class="stock-critique">
                                <?= htmlspecialchars($alerte['quantite_stock']) ?>
                            </td>
                            <td><?= htmlspecialchars($alerte['seuil_alerte']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p class="aucune-alerte">Aucune alerte de stock.</p>
        <?php endif; ?>
    </section>

    <section class="alerte-section">
        <h2>Alertes de péremption (30 jours)</h2>

        <?php if (count($alertesPeremption) > 0): ?>
            <table class="table-alertes">
                <thead>
                    <tr>
                        <th>Médicament</th>
                        <th>Dosage</th>
                        <th>Date de péremption</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($alertesPeremption as $alerte): ?>
                        <tr>
                            <td><?= htmlspecialchars($alerte['nom']) ?></td>
                            <td><?= htmlspecialchars($alerte['dosage'] ?? '') ?></td>
                            <td class="peremption-proche">
                                <?= date('d/m/Y', strtotime($alerte['date_peremption'])) ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p class="aucune-alerte">Aucune péremption proche.</p>
        <?php endif; ?>
    </section>

</div>

</body>
</html>
