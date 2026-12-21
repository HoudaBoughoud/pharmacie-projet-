<?php
require_once __DIR__ . '/../includes/auth.php';
verifierRole(['administrateur']);
$types = [
    'categorie' => ['id_categorie', 'libelle', 'Catégories'],
    'fournisseur' => ['id_fournisseur', 'nom', 'Fournisseurs'],
    'service' => ['id_service', 'nom', 'Services']
];
$type = $_POST['type'] ?? $_GET['type'] ?? 'categorie';
if (!is_string($type) || !isset($types[$type])) $type = 'categorie';
[$cle, $champ, $titre] = $types[$type];
$erreur = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_var($_POST['id'] ?? 0, FILTER_VALIDATE_INT) ?: 0;
    $nom = trim($_POST['nom'] ?? '');
    $action = $_POST['action'] ?? '';
    try {
        if ($action === 'supprimer' && $id > 0) {
            $pdo->prepare("DELETE FROM $type WHERE $cle = ?")->execute([$id]);
        } elseif ($action === 'enregistrer' && $nom !== '' && strlen($nom) <= ($type === 'fournisseur' ? 120 : 100)) {
            $email = trim($_POST['email'] ?? '');
            $telephone = trim($_POST['telephone'] ?? '');
            if ($type === 'fournisseur' && (($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL))
                || strlen($email) > 150 || strlen($telephone) > 20)) {
                throw new InvalidArgumentException('Coordonnées invalides.');
            }
            if ($type === 'fournisseur') {
                if ($id > 0) $pdo->prepare('UPDATE fournisseur SET nom=?, telephone=?, email=? WHERE id_fournisseur=?')->execute([$nom,$telephone,$email,$id]);
                else $pdo->prepare('INSERT INTO fournisseur (nom,telephone,email) VALUES (?,?,?)')->execute([$nom,$telephone,$email]);
            } elseif ($id > 0) {
                $pdo->prepare("UPDATE $type SET $champ = ? WHERE $cle = ?")->execute([$nom,$id]);
            } else {
                $pdo->prepare("INSERT INTO $type ($champ) VALUES (?)")->execute([$nom]);
            }
        } else throw new InvalidArgumentException('Saisie invalide.');
        header('Location: referentiels.php?type=' . $type . '&ok=1');
        exit;
    } catch (InvalidArgumentException $e) {
        $erreur = $e->getMessage();
    } catch (PDOException $e) {
        $erreur = 'Opération impossible. Cet élément est peut-être déjà utilisé ou existe déjà.';
    }
}
$lignes = $pdo->query("SELECT * FROM $type ORDER BY $champ")->fetchAll();
$edit = null;
foreach ($lignes as $ligne) if ((int)$ligne[$cle] === (int)($_GET['edit'] ?? 0)) $edit = $ligne;
?>
<?php $pageTitle = 'Référentiels'; require __DIR__ . '/../includes/header.php'; ?>
<main class="contenu page-admin"><h1>Référentiels</h1>
<nav><?php foreach ($types as $t => $info): ?><a href="?type=<?= $t ?>"><?= $info[2] ?></a> · <?php endforeach; ?></nav>
<?php if ($erreur): ?><p role="alert"><?= htmlspecialchars($erreur) ?></p><?php endif; ?>
<?php if (isset($_GET['ok'])): ?><p role="status">Modification enregistrée.</p><?php endif; ?>
<section class="bloc-admin"><h2><?= htmlspecialchars($titre) ?></h2>
<form method="post">
<?= csrfField() ?>
<input type="hidden" name="type" value="<?= $type ?>">
<input type="hidden" name="action" value="enregistrer">
<input type="hidden" name="id" value="<?= (int)($edit[$cle] ?? 0) ?>">
<label>Nom <input name="nom" required maxlength="120" value="<?= htmlspecialchars($edit[$champ] ?? '') ?>"></label>
<?php if ($type === 'fournisseur'): ?>
<label>Téléphone <input name="telephone" maxlength="20" value="<?= htmlspecialchars($edit['telephone'] ?? '') ?>"></label>
<label>E-mail <input type="email" name="email" maxlength="150" value="<?= htmlspecialchars($edit['email'] ?? '') ?>"></label>
<?php endif; ?>
<button type="submit">Enregistrer</button> <a href="?type=<?= $type ?>">Annuler</a>
</form></section>
<section class="bloc-admin"><div class="table-scroll"><table><thead><tr><th>Nom</th><th>Actions</th></tr></thead><tbody>
<?php foreach ($lignes as $ligne): ?><tr><td><?= htmlspecialchars($ligne[$champ]) ?></td><td>
<a href="?type=<?= $type ?>&amp;edit=<?= (int)$ligne[$cle] ?>">Modifier</a>
<form method="post" class="inline-form" data-confirm="Supprimer cet élément ?">
<?= csrfField() ?><input type="hidden" name="type" value="<?= $type ?>">
<input type="hidden" name="action" value="supprimer"><input type="hidden" name="id" value="<?= (int)$ligne[$cle] ?>">
<button type="submit">Supprimer</button></form></td></tr><?php endforeach; ?>
</tbody></table></div></section></main>
<?php require __DIR__ . '/../includes/footer.php'; ?>

