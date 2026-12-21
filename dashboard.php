<?php
require_once __DIR__ . '/includes/auth.php';
verifierConnexion();

require_once __DIR__ . '/config/connexion.php';

// Nombre total de médicaments
$totalMedicaments = $pdo->query(
    "SELECT COUNT(*) FROM medicament WHERE actif = 1"
)->fetchColumn();

$valeurStock = $pdo->query("SELECT COALESCE(SUM(prix * quantite_stock), 0) FROM medicament WHERE actif = 1")->fetchColumn();

// Nombre de catégories
$totalCategories = $pdo->query(
    "SELECT COUNT(*) FROM categorie"
)->fetchColumn();

// Nombre de fournisseurs
$totalFournisseurs = $pdo->query(
    "SELECT COUNT(*) FROM fournisseur"
)->fetchColumn();

// Nombre total de mouvements
$totalMouvements = $pdo->query(
    "SELECT COUNT(*) FROM mouvement_stock"
)->fetchColumn();

// Nombre de médicaments en stock faible
$totalStockFaible = $pdo->query(
    "SELECT COUNT(*) FROM medicament
     WHERE actif = 1 AND quantite_stock <= seuil_alerte"
)->fetchColumn();

// Nombre de médicaments proches de la péremption
$totalPeremption = $pdo->query(
    "SELECT COUNT(*) FROM medicament
     WHERE actif = 1 AND date_peremption <= DATE_ADD(CURDATE(), INTERVAL 30 DAY)"
)->fetchColumn();

// Les 5 derniers mouvements
$sql = "SELECT m.type_mouvement, m.quantite, m.date_mouvement,
               med.nom AS nom_medicament,
               u.nom AS nom_utilisateur,
               s.nom AS nom_service
        FROM mouvement_stock m
        INNER JOIN medicament med ON m.id_medicament = med.id_medicament
        INNER JOIN utilisateur u ON m.id_utilisateur = u.id_utilisateur
        LEFT JOIN service s ON m.id_service = s.id_service
        ORDER BY m.date_mouvement DESC
        LIMIT 5";

$derniersMouvements = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tableau de bord - Pharmacie Hospitalière</title>

    <link rel="stylesheet" href="<?= htmlspecialchars(APP_BASE, ENT_QUOTES, 'UTF-8') ?>/assets/css/style.css?v=3">

    <style>
        /* =================================
           CONTENU PRINCIPAL
        ================================= */

        .dashboard {
            margin-left: 220px;
            padding: 30px;
            min-height: 100vh;
        }

        .dashboard-header {
            background: #ffffff;
            padding: 25px 28px;
            border-radius: 12px;
            border-left: 5px solid #176b87;
            box-shadow: 0 3px 12px rgba(18, 59, 99, 0.05);
            margin-bottom: 28px;
        }

        .dashboard-header h1 {
            margin-bottom: 5px;
            font-size: 26px;
        }

        .dashboard-header p {
            color: #718096;
            margin-bottom: 0;
            font-size: 14px;
        }

        .welcome-label {
            color: #176b87;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 5px;
        }

        /* =================================
           CARTES STATISTIQUES
        ================================= */

        .cards {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: #ffffff;
            padding: 22px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(18, 59, 99, 0.06);
            border: 1px solid #e5ebf1;
            display: flex;
            align-items: center;
            gap: 16px;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 18px rgba(18, 59, 99, 0.10);
        }

        .stat-icon {
            width: 52px;
            height: 52px;
            min-width: 52px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            background: #eaf2f8;
        }

        .stat-info h3 {
            color: #718096;
            font-size: 13px;
            font-weight: normal;
            margin: 0 0 5px;
        }

        .stat-number {
            color: #123b63;
            font-size: 28px;
            font-weight: bold;
            line-height: 1.2;
        }

        /* Couleurs des cartes */

        .stat-card.blue {
            border-top: 3px solid #176b87;
        }

        .stat-card.light-blue {
            border-top: 3px solid #72a9ce;
        }

        .stat-card.warning {
            border-top: 3px solid #d97706;
        }

        .stat-card.danger {
            border-top: 3px solid #c43d45;
        }

        .stat-card.warning .stat-number {
            color: #d97706;
        }

        .stat-card.danger .stat-number {
            color: #c43d45;
        }

        /* =================================
           HISTORIQUE DES MOUVEMENTS
        ================================= */

        .section {
            background: #ffffff;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(18, 59, 99, 0.06);
            border: 1px solid #e5ebf1;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            gap: 10px;
            flex-wrap: wrap;
        }

        .section-header h2 {
            color: #123b63;
            font-size: 19px;
            margin: 0;
        }

        .section-subtitle {
            color: #8794a3;
            font-size: 12px;
            margin: 5px 0 0;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        .dashboard table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        .dashboard th {
            background: #eaf2f8;
            color: #123b63;
            font-size: 13px;
            padding: 14px 12px;
        }

        .dashboard td {
            padding: 13px 12px;
            font-size: 13px;
            color: #526273;
        }

        .dashboard tr:hover td {
            background: #f5f9fc;
        }

        /* Badges entrée et sortie */

        .movement-badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
        }

        .entree {
            color: #16804a;
            background: #e8f7ef;
        }

        .sortie {
            color: #b42318;
            background: #fef0ee;
        }

        /* =================================
           RESPONSIVE
        ================================= */

        @media (max-width: 1100px) {
            .cards {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 768px) {
            .dashboard {
                margin-left: 0;
                padding: 15px;
            }

            .cards {
                grid-template-columns: 1fr;
                gap: 12px;
            }

            .dashboard-header {
                padding: 20px;
            }

            .dashboard-header h1 {
                font-size: 22px;
            }

            .section {
                padding: 15px;
            }
        }
    </style>
</head>

<body>

    <?php require_once __DIR__ . '/includes/sidebar.php'; ?>

    <main class="dashboard">

        <!-- En-tête -->
        <header class="dashboard-header">

            <div class="welcome-label">
                ESPACE DE GESTION
            </div>

            <h1>Tableau de bord</h1>

            <p>
                Bienvenue dans le système de gestion de stock
                de la pharmacie hospitalière.
            </p>

        </header>

        <!-- Cartes statistiques -->
        <div class="cards">

            <div class="stat-card blue">
                <div class="stat-icon">💊</div>

                <div class="stat-info">
                    <h3>Total des médicaments</h3>
                    <div class="stat-number">
                        <?= $totalMedicaments ?>
                    </div>
                </div>
            </div>

            <div class="stat-card light-blue">
                <div class="stat-icon">📂</div>

                <div class="stat-info">
                    <h3>Catégories</h3>
                    <div class="stat-number">
                        <?= $totalCategories ?>
                    </div>
                </div>
            </div>

            <div class="stat-card light-blue">
                <div class="stat-icon">💰</div>
                <div class="stat-info"><h3>Valeur du stock</h3>
                <div class="stat-number"><?= number_format((float)$valeurStock, 2, ',', ' ') ?> DH</div></div>
            </div>
            <div class="stat-card light-blue">
                <div class="stat-icon">🏢</div>
                <div class="stat-info"><h3>Fournisseurs</h3>
                <div class="stat-number"><?= $totalFournisseurs ?></div></div>
            </div>

            <div class="stat-card blue">
                <div class="stat-icon">📦</div>

                <div class="stat-info">
                    <h3>Mouvements de stock</h3>
                    <div class="stat-number">
                        <?= $totalMouvements ?>
                    </div>
                </div>
            </div>

            <div class="stat-card danger">
                <div class="stat-icon">⚠️</div>

                <div class="stat-info">
                    <h3>Stocks faibles</h3>
                    <div class="stat-number">
                        <?= $totalStockFaible ?>
                    </div>
                </div>
            </div>

            <div class="stat-card warning">
                <div class="stat-icon">📅</div>

                <div class="stat-info">
                    <h3>Péremptions proches</h3>
                    <div class="stat-number">
                        <?= $totalPeremption ?>
                    </div>
                </div>
            </div>

        </div>

        <!-- Derniers mouvements -->
        <section class="section">

            <div class="section-header">

                <div>
                    <h2>Derniers mouvements de stock</h2>
                    <p class="section-subtitle">
                        Les cinq opérations les plus récentes.
                    </p>
                </div>

            </div>

            <div class="table-wrapper">

                <table>

                    <thead>
                        <tr>
                            <th>Type</th>
                            <th>Médicament</th>
                            <th>Quantité</th>
                            <th>Utilisateur</th>
                            <th>Service</th>
                            <th>Date</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($derniersMouvements as $mouvement): ?>

                            <tr>

                                <td>
                                    <span class="movement-badge <?= htmlspecialchars($mouvement['type_mouvement']) ?>">
                                        <?= htmlspecialchars(ucfirst($mouvement['type_mouvement'])) ?>
                                    </span>
                                </td>

                                <td>
                                    <?= htmlspecialchars($mouvement['nom_medicament']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($mouvement['quantite']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($mouvement['nom_utilisateur']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($mouvement['nom_service'] ?? '—') ?>
                                </td>

                                <td>
                                    <?= date('d/m/Y H:i', strtotime($mouvement['date_mouvement'])) ?>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                        <?php if (empty($derniersMouvements)): ?>

                            <tr>
                                <td colspan="6" style="text-align:center;">
                                    Aucun mouvement de stock enregistré.
                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </section>

    </main>

</body>
</html>
