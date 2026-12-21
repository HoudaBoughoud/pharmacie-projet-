<?php
require_once __DIR__ . '/../includes/auth.php';
verifierRole(['administrateur']);
$erreur = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $id = filter_var($_POST['id'] ?? 0, FILTER_VALIDATE_INT) ?: 0;
    try {
        if ($action === 'statut' && $id > 0 && $id !== (int)$_SESSION['id_utilisateur']) {
            $stmt = $pdo->prepare('UPDATE utilisateur SET actif = 1 - actif WHERE id_utilisateur = ?');
            $stmt->execute([$id]);
        } elseif ($action === 'enregistrer') {
            $nom = trim($_POST['nom'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $role = $_POST['role'] ?? '';
            $mdp = $_POST['mot_de_passe'] ?? '';
            if ($nom === '' || strlen($nom) > 100 || !filter_var($email, FILTER_VALIDATE_EMAIL)
                || strlen($email) > 150 || !in_array($role, ['administrateur','pharmacien'], true)
                || (($id === 0 || $mdp !== '') && strlen($mdp) < 8)) {
                throw new InvalidArgumentException('Vérifiez les champs. Le mot de passe doit contenir au moins 8 caractères.');
            }
            if ($id > 0) {
                if ($id === (int)$_SESSION['id_utilisateur'] && $role !== 'administrateur') {
                    throw new InvalidArgumentException('Vous ne pouvez pas retirer votre rôle.');
                }
                $sql = 'UPDATE utilisateur SET nom = ?, email = ?, role = ?';
                $args = [$nom, $email, $role];
                if ($mdp !== '') {
                    $sql .= ', mot_de_passe = ?';
                    $args[] = password_hash($mdp, PASSWORD_DEFAULT);
                }
                $args[] = $id;
                $pdo->prepare($sql . ' WHERE id_utilisateur = ?')->execute($args);
            } else {
                $pdo->prepare('INSERT INTO utilisateur (nom,email,role,mot_de_passe) VALUES (?,?,?,?)')
                    ->execute([$nom, $email, $role, password_hash($mdp, PASSWORD_DEFAULT)]);
            }
        } else {
            throw new InvalidArgumentException('Action invalide.');
        }
        header('Location: utilisateurs.php?ok=1');
        exit;
    } catch (InvalidArgumentException $e) {
        $erreur = $e->getMessage();
    } catch (PDOException $e) {
        $erreur = 'Enregistrement impossible. Vérifiez notamment l’unicité de l’e-mail.';
    }
}
$users = $pdo->query('SELECT id_utilisateur, nom, email, role, actif FROM utilisateur ORDER BY nom')->fetchAll();
$edit = null;
foreach ($users as $u) if ((int)$u['id_utilisateur'] === (int)($_GET['edit'] ?? 0)) $edit = $u;
?>
<?php $pageTitle = 'Utilisateurs'; require __DIR__ . '/../includes/header.php'; ?>
<main class="contenu page-admin"><h1>Gestion des utilisateurs</h1>
<?php if ($erreur): ?><p role="alert"><?= htmlspecialchars($erreur) ?></p><?php endif; ?>
<?php if (isset($_GET['ok'])): ?><p role="status">Modification enregistrée.</p><?php endif; ?>
<section class="bloc-admin"><h2><?= $edit ? 'Modifier le compte' : 'Nouveau compte' ?></h2>
<form method="post">
<?= csrfField() ?>
<input type="hidden" name="action" value="enregistrer">
<input type="hidden" name="id" value="<?= (int)($edit['id_utilisateur'] ?? 0) ?>">
<label>Nom <input name="nom" maxlength="100" required value="<?= htmlspecialchars($edit['nom'] ?? '') ?>"></label>
<label>E-mail <input type="email" name="email" maxlength="150" required value="<?= htmlspecialchars($edit['email'] ?? '') ?>"></label>
<label>Rôle <select name="role">
<?php foreach (['pharmacien','administrateur'] as $r): ?><option <?= ($edit['role'] ?? '') === $r ? 'selected' : '' ?>><?= $r ?></option><?php endforeach; ?>
</select></label>
<label>Mot de passe <?= $edit ? '(laisser vide pour conserver)' : '' ?>
<input type="password" name="mot_de_passe" minlength="8" autocomplete="new-password" <?= $edit ? '' : 'required' ?>></label>
<button type="submit">Enregistrer</button> <a href="utilisateurs.php">Annuler</a>
</form></section>
<section class="bloc-admin"><h2>Comptes</h2><div class="table-scroll"><table>
<thead><tr><th>Nom</th><th>E-mail</th><th>Rôle</th><th>État</th><th>Actions</th></tr></thead><tbody>
<?php foreach ($users as $u): ?><tr>
<td><?= htmlspecialchars($u['nom']) ?></td><td><?= htmlspecialchars($u['email']) ?></td><td><?= htmlspecialchars($u['role']) ?></td>
<td><?= $u['actif'] ? 'Actif' : 'Désactivé' ?></td><td>
<a href="?edit=<?= (int)$u['id_utilisateur'] ?>">Modifier</a>
<?php if ((int)$u['id_utilisateur'] !== (int)$_SESSION['id_utilisateur']): ?>
<form method="post" class="inline-form" data-confirm="Modifier le statut de ce compte ?">
<?= csrfField() ?><input type="hidden" name="action" value="statut">
<input type="hidden" name="id" value="<?= (int)$u['id_utilisateur'] ?>">
<button type="submit"><?= $u['actif'] ? 'Désactiver' : 'Activer' ?></button></form>
<?php endif; ?></td></tr><?php endforeach; ?>
</tbody></table></div></section></main>
<?php require __DIR__ . '/../includes/footer.php'; ?>

