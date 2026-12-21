<?php
require_once __DIR__ . '/../includes/auth.php';
verifierConnexion();

require_once __DIR__ . '/../config/connexion.php';

$nom = is_string($_GET['nom'] ?? null) ? trim($_GET['nom']) : '';
$categorie = filter_var($_GET['categorie'] ?? 0, FILTER_VALIDATE_INT) ?: 0;
$fournisseur = filter_var($_GET['fournisseur'] ?? 0, FILTER_VALIDATE_INT) ?: 0;
$stock = $_GET['stock'] ?? '';
$expiration = $_GET['expiration'] ?? '';
$where = ['m.actif = 1'];
$args = [];
if ($nom !== '') { $where[] = 'm.nom LIKE ?'; $args[] = '%' . $nom . '%'; }
if ($categorie > 0) { $where[] = 'm.id_categorie = ?'; $args[] = $categorie; }
if ($fournisseur > 0) { $where[] = 'm.id_fournisseur = ?'; $args[] = $fournisseur; }
if ($stock === 'faible') $where[] = 'm.quantite_stock <= m.seuil_alerte';
if ($stock === 'normal') $where[] = 'm.quantite_stock > m.seuil_alerte';
if ($expiration === 'proche') $where[] = 'm.date_peremption <= DATE_ADD(CURDATE(), INTERVAL 30 DAY)';
if ($expiration === 'perime') $where[] = 'm.date_peremption < CURDATE()';
if ($expiration === 'valide') $where[] = 'm.date_peremption > DATE_ADD(CURDATE(), INTERVAL 30 DAY)';
$sql = 'SELECT m.*, c.libelle AS categorie, f.nom AS fournisseur FROM medicament m
    JOIN categorie c ON c.id_categorie = m.id_categorie
    JOIN fournisseur f ON f.id_fournisseur = m.id_fournisseur
    WHERE ' . implode(' AND ', $where) . ' ORDER BY m.nom';
$stmt = $pdo->prepare($sql);
$stmt->execute($args);
$medicaments = $stmt->fetchAll();
$categories = $pdo->query('SELECT * FROM categorie ORDER BY libelle')->fetchAll();
$fournisseurs = $pdo->query('SELECT * FROM fournisseur ORDER BY nom')->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des médicaments</title>

    <link rel="stylesheet"
          href="<?= htmlspecialchars(APP_BASE, ENT_QUOTES, 'UTF-8') ?>/assets/css/style.css?v=3">

    <style>
        .contenu {
            margin-left: 220px;
            padding: 30px;
            background: #f3f6fa;
            min-height: 100vh;
        }

        .entete-page {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 25px;
        }

        .entete-page h1 {
            color: #123b63;
            font-size: 27px;
            margin-bottom: 7px;
        }

        .entete-page p {
            color: #526273;
            font-size: 14px;
        }

        .compteur {
            background: #dceaf5;
            color: #123b63;
            padding: 10px 18px;
            border-radius: 8px;
            font-weight: bold;
        }

        .bloc-tableau {
            background: white;
            padding: 22px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(18, 59, 99, 0.07);
        }

        .recherche {
            width: 100%;
            max-width: 400px;
            padding: 12px 15px;
            border: 1px solid #d5e0eb;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
            outline: none;
        }

        .recherche:focus {
            border-color: #176b87;
            box-shadow: 0 0 0 3px rgba(23, 107, 135, 0.10);
        }

        .tableau-responsive {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1050px;
        }

        thead {
            background: #123b63;
            color: white;
        }

        th {
            padding: 15px 12px;
            text-align: left;
            font-size: 13px;
            font-weight: 600;
        }

        td {
            padding: 14px 12px;
            border-bottom: 1px solid #e5ebf1;
            color: #34465a;
            font-size: 13px;
        }

        tbody tr:hover {
            background: #f1f7fc;
        }

        .id-medicament {
            color: #176b87;
            font-weight: bold;
        }

        .prix {
            color: #123b63;
            font-weight: bold;
        }

        .badge-stock {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            white-space: nowrap;
        }

        .stock-faible {
            background: #fde8e8;
            color: #b42318;
        }

        .stock-normal {
            background: #e3f4eb;
            color: #18794e;
        }

        .actions {
            white-space: nowrap;
        }

        .btn-modifier,
        .btn-supprimer {
            display: inline-block;
            padding: 8px 11px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 12px;
            font-weight: bold;
            margin: 2px;
        }

        .btn-modifier {
            background: #dceaf5;
            color: #123b63;
        }

        .btn-modifier:hover {
            background: #c8deee;
        }

        .btn-supprimer {
            background: #fde8e8;
            color: #b42318;
        }

        .btn-supprimer:hover {
            background: #fbd2d2;
        }

        .aucun-resultat {
            text-align: center;
            padding: 25px;
            color: #718096;
        }

        @media (max-width: 768px) {
            .contenu {
                margin-left: 0;
                padding: 18px;
            }

            .entete-page h1 {
                font-size: 22px;
            }

            .bloc-tableau {
                padding: 15px;
            }
        }
    </style>
</head>

<body>

<?php require_once __DIR__ . '/../includes/sidebar.php'; ?>

<main class="contenu">

    <div class="entete-page">
        <div>
            <h1>Liste des médicaments</h1>
            <p>Consultez et gérez les médicaments disponibles dans la pharmacie.</p>
        </div>

        <div class="compteur">
            <?= count($medicaments) ?> médicaments
        </div>
    </div>

    <section class="bloc-tableau">

        <p><a class="btn-modifier" href="ajouter.php">Ajouter un médicament</a></p>
        <?php if (isset($_GET['archive'])): ?><p role="status">Médicament archivé.</p><?php endif; ?>
        <form method="get" class="filtres-catalogue">
        <label>Nom <input name="nom" value="<?= htmlspecialchars($nom) ?>"></label>
        <label>Catégorie <select name="categorie"><option value="0">Toutes</option>
        <?php foreach ($categories as $c): ?><option value="<?= (int)$c['id_categorie'] ?>" <?= $categorie === (int)$c['id_categorie'] ? 'selected' : '' ?>><?= htmlspecialchars($c['libelle']) ?></option><?php endforeach; ?>
        </select></label>
        <label>Fournisseur <select name="fournisseur"><option value="0">Tous</option>
        <?php foreach ($fournisseurs as $f): ?><option value="<?= (int)$f['id_fournisseur'] ?>" <?= $fournisseur === (int)$f['id_fournisseur'] ? 'selected' : '' ?>><?= htmlspecialchars($f['nom']) ?></option><?php endforeach; ?>
        </select></label>
        <label>Stock <select name="stock"><option value="">Tous</option>
        <option value="faible" <?= $stock === 'faible' ? 'selected' : '' ?>>Faible</option>
        <option value="normal" <?= $stock === 'normal' ? 'selected' : '' ?>>Normal</option></select></label>
        <label>Péremption <select name="expiration"><option value="">Toutes</option>
        <?php foreach (['proche'=>'Sous 30 jours ou périmé','perime'=>'Périmé','valide'=>'Au-delà de 30 jours'] as $v=>$l): ?>
        <option value="<?= $v ?>" <?= $expiration === $v ? 'selected' : '' ?>><?= $l ?></option><?php endforeach; ?></select></label>
        <button type="submit">Filtrer</button> <a href="liste.php">Réinitialiser</a>
        </form>
        <?php if (!$medicaments): ?><p>Aucun médicament trouvé.</p><?php endif; ?>
        <div class="tableau-responsive">

            <table id="tableMedicaments">

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nom</th>
                        <th>Dosage</th>
                        <th>Catégorie</th>
                        <th>Fournisseur</th>
                        <th>Prix</th>
                        <th>Stock</th>
                        <th>Date de péremption</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($medicaments as $m): ?>

                        <tr>

                            <td class="id-medicament">
                                #<?= htmlspecialchars($m['id_medicament']) ?>
                            </td>

                            <td>
                                <strong>
                                    <?= htmlspecialchars($m['nom']) ?>
                                </strong>
                            </td>

                            <td>
                                <?= htmlspecialchars($m['dosage'] ?? '') ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($m['categorie'] ?? 'Non définie') ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($m['fournisseur'] ?? 'Non défini') ?>
                            </td>

                            <td class="prix">
                                <?= number_format((float)$m['prix'], 2, ',', ' ') ?> DH
                            </td>

                            <td>

                                <?php if ($m['quantite_stock'] <= $m['seuil_alerte']): ?>

                                    <span class="badge-stock stock-faible">
                                        <?= htmlspecialchars($m['quantite_stock']) ?>
                                        · Stock faible
                                    </span>

                                <?php else: ?>

                                    <span class="badge-stock stock-normal">
                                        <?= htmlspecialchars($m['quantite_stock']) ?>
                                        · Normal
                                    </span>

                                <?php endif; ?>

                            </td>

                            <td>
                                <?= htmlspecialchars($m['date_peremption']) ?>
                            </td>

                            <td class="actions">

                                <a class="btn-modifier"
                                   href="<?= htmlspecialchars(APP_BASE, ENT_QUOTES, 'UTF-8') ?>/medicaments/modifier.php?id=<?= (int)$m['id_medicament'] ?>">
                                    Modifier
                                </a>

                                <?php if ($_SESSION['role'] === 'administrateur'): ?>
                                <a class="btn-supprimer"
                                   href="<?= htmlspecialchars(APP_BASE, ENT_QUOTES, 'UTF-8') ?>/medicaments/supprimer.php?id=<?= (int)$m['id_medicament'] ?>"
                                   >
                                    Archiver
                                </a>
                                <?php endif; ?>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

            <p id="aucunResultat" class="aucun-resultat" style="display:none;">
                Aucun médicament trouvé.
            </p>

        </div>

    </section>

</main>



</body>
</html>
