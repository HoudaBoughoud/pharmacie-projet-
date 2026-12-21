<?php
require_once __DIR__ . '/../includes/auth.php';
verifierRole(['pharmacien', 'administrateur']);
require_once __DIR__ . '/../config/connexion.php';

$erreur = '';
$succes = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nom = trim($_POST['nom'] ?? '');
    $dosage = trim($_POST['dosage'] ?? '');
    $prix = $_POST['prix'] ?? '';
    $date_peremption = $_POST['date_peremption'] ?? '';
    $quantite_stock = '0';
    $seuil_alerte = $_POST['seuil_alerte'] ?? '';
    $id_categorie = $_POST['id_categorie'] ?? '';
    $id_fournisseur = $_POST['id_fournisseur'] ?? '';

    if (
        $nom === '' || $prix === '' || $date_peremption === '' ||
        $quantite_stock === '' || $seuil_alerte === '' ||
        $id_categorie === '' || $id_fournisseur === ''
    ) {
        $erreur = "Veuillez remplir tous les champs obligatoires.";
    } elseif (
        !is_numeric($prix) || $prix < 0 ||
        !ctype_digit((string)$quantite_stock) ||
        !ctype_digit((string)$seuil_alerte) ||
        (int)$id_categorie <= 0 || (int)$id_fournisseur <= 0
    ) {
        $erreur = "Veuillez saisir des valeurs valides.";
    } else {
        try {
            $sql = "INSERT INTO medicament
                    (nom, dosage, prix, date_peremption, quantite_stock,
                     seuil_alerte, id_categorie, id_fournisseur)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                $nom,
                $dosage,
                $prix,
                $date_peremption,
                $quantite_stock,
                $seuil_alerte,
                $id_categorie,
                $id_fournisseur
            ]);

            $succes = "Le médicament a été ajouté avec succès.";

        } catch (PDOException $e) {
            $erreur = "Erreur lors de l'ajout du médicament.";
        }
    }
}

$categories = $pdo->query(
    "SELECT * FROM categorie ORDER BY libelle"
)->fetchAll(PDO::FETCH_ASSOC);

$fournisseurs = $pdo->query(
    "SELECT * FROM fournisseur ORDER BY nom"
)->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un médicament</title>

    <link rel="stylesheet"
          href="<?= htmlspecialchars(APP_BASE, ENT_QUOTES, 'UTF-8') ?>/assets/css/style.css?v=3">

    <style>
        .contenu {
            margin-left: 220px;
            min-height: 100vh;
            padding: 30px;
            background: #f3f6fa;
        }

        .entete-page {
            margin-bottom: 25px;
        }

        .entete-page h1 {
            color: #123b63;
            font-size: 27px;
            margin-bottom: 8px;
        }

        .entete-page p {
            color: #526273;
            font-size: 14px;
        }

        .formulaire-card {
            max-width: 850px;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(18, 59, 99, 0.07);
        }

        .formulaire-card h2 {
            color: #123b63;
            font-size: 18px;
            margin-bottom: 22px;
            padding-bottom: 14px;
            border-bottom: 1px solid #e5ebf1;
        }

        .grille-formulaire {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .groupe {
            margin-bottom: 5px;
        }

        .groupe label {
            display: block;
            color: #34465a;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .groupe input,
        .groupe select {
            width: 100%;
            padding: 12px;
            border: 1px solid #d5e0eb;
            border-radius: 7px;
            background: #fff;
            color: #34465a;
            font-size: 14px;
            box-sizing: border-box;
            outline: none;
        }

        .groupe input:focus,
        .groupe select:focus {
            border-color: #176b87;
            box-shadow: 0 0 0 3px rgba(23, 107, 135, 0.10);
        }

        .actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 28px;
        }

        .btn-enregistrer {
            display: inline-block;
            padding: 12px 20px;
            background: #123b63;
            color: white;
            border: none;
            border-radius: 7px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
        }

        .btn-enregistrer:hover {
            background: #176b87;
        }

        .btn-retour {
            display: inline-block;
            padding: 12px 18px;
            background: #dceaf5;
            color: #123b63;
            border-radius: 7px;
            font-size: 14px;
            font-weight: bold;
            text-decoration: none;
        }

        .btn-retour:hover {
            background: #c8deee;
        }

        .message-erreur {
            padding: 13px 16px;
            margin-bottom: 20px;
            background: #fde8e8;
            color: #b42318;
            border-radius: 7px;
            font-size: 14px;
        }

        .message-succes {
            padding: 13px 16px;
            margin-bottom: 20px;
            background: #e3f4eb;
            color: #18794e;
            border-radius: 7px;
            font-size: 14px;
        }

        .lien-liste {
            display: inline-block;
            margin-bottom: 18px;
            color: #176b87;
            font-size: 14px;
            font-weight: bold;
            text-decoration: none;
        }

        @media (max-width: 768px) {
            .contenu {
                margin-left: 0;
                padding: 18px;
            }

            .grille-formulaire {
                grid-template-columns: 1fr;
            }

            .formulaire-card {
                padding: 20px;
            }

            .entete-page h1 {
                font-size: 22px;
            }
        }
    </style>
</head>

<body>

<?php require_once __DIR__ . '/../includes/sidebar.php'; ?>

<main class="contenu">

    <div class="entete-page">
        <h1>Ajouter un médicament</h1>
        <p>Enregistrez un nouveau médicament dans le stock de la pharmacie hospitalière.</p>
    </div>

    <section class="formulaire-card">

        <h2>Informations du médicament</h2>

        <?php if ($erreur): ?>
            <div class="message-erreur">
                <?= htmlspecialchars($erreur) ?>
            </div>
        <?php endif; ?>

        <?php if ($succes): ?>
            <div class="message-succes">
                <?= htmlspecialchars($succes) ?>
            </div>

            <a href="liste.php" class="lien-liste">
                Consulter la liste des médicaments
            </a>
        <?php endif; ?>

        <form method="POST">
<?= csrfField() ?>

            <div class="grille-formulaire">

                <div class="groupe">
                    <label>Nom du médicament *</label>
                    <input type="text" name="nom"
                           value="<?= htmlspecialchars($_POST['nom'] ?? '') ?>"
                           required>
                </div>

                <div class="groupe">
                    <label>Dosage</label>
                    <input type="text" name="dosage"
                           placeholder="Ex : 500 mg"
                           value="<?= htmlspecialchars($_POST['dosage'] ?? '') ?>">
                </div>

                <div class="groupe">
                    <label>Prix (DH) *</label>
                    <input type="number" name="prix"
                           min="0" step="0.01"
                           value="<?= htmlspecialchars($_POST['prix'] ?? '') ?>"
                           required>
                </div>

                <div class="groupe">
                    <label>Date de péremption *</label>
                    <input type="date" name="date_peremption"
                           value="<?= htmlspecialchars($_POST['date_peremption'] ?? '') ?>"
                           required>
                </div>

                <div class="groupe">
                    <label>Quantité initiale en stock *</label>
                    <input type="number" name="quantite_stock" readonly
                           min="0"
                           value="0"
                           required>
                </div>

                <div class="groupe">
                    <label>Seuil d'alerte *</label>
                    <input type="number" name="seuil_alerte"
                           min="0"
                           value="<?= htmlspecialchars($_POST['seuil_alerte'] ?? '10') ?>"
                           required>
                </div>

                <div class="groupe">
                    <label>Catégorie *</label>
                    <select name="id_categorie" required>
                        <option value="">-- Choisir une catégorie --</option>

                        <?php foreach ($categories as $categorie): ?>
                            <option
                                value="<?= $categorie['id_categorie'] ?>"
                                <?= (string)($_POST['id_categorie'] ?? '') === (string)$categorie['id_categorie'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($categorie['libelle']) ?>
                            </option>
                        <?php endforeach; ?>

                    </select>
                </div>

                <div class="groupe">
                    <label>Fournisseur *</label>
                    <select name="id_fournisseur" required>
                        <option value="">-- Choisir un fournisseur --</option>

                        <?php foreach ($fournisseurs as $fournisseur): ?>
                            <option
                                value="<?= $fournisseur['id_fournisseur'] ?>"
                                <?= (string)($_POST['id_fournisseur'] ?? '') === (string)$fournisseur['id_fournisseur'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($fournisseur['nom']) ?>
                            </option>
                        <?php endforeach; ?>

                    </select>
                </div>

            </div>

            <div class="actions">
                <button type="submit" class="btn-enregistrer">
                    Enregistrer le médicament
                </button>

                <a href="liste.php" class="btn-retour">
                    Retour à la liste
                </a>
            </div>

        </form>

    </section>

</main>

</body>
</html>
