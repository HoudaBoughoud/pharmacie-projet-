<?php
require_once __DIR__ . '/includes/auth.php';

require_once __DIR__ . '/config/connexion.php';

// Si l'utilisateur est déjà connecté
if (isset($_SESSION['id_utilisateur'])) {
    header('Location: dashboard.php');
    exit;
}

$erreur = '';

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email'] ?? '');
    $mot_de_passe = $_POST['mot_de_passe'] ?? '';

    if ($email === '' || $mot_de_passe === '') {

        $erreur = "Veuillez remplir tous les champs.";

    } else {

        $stmt = $pdo->prepare("
            SELECT id_utilisateur, nom, email, mot_de_passe, role
            FROM utilisateur
            WHERE email = ? AND actif = 1
        ");

        $stmt->execute([$email]);
        $utilisateur = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($utilisateur && password_verify($mot_de_passe, $utilisateur['mot_de_passe'])) {

            session_regenerate_id(true);

            $_SESSION['id_utilisateur'] = $utilisateur['id_utilisateur'];
            $_SESSION['nom'] = $utilisateur['nom'];
            $_SESSION['email'] = $utilisateur['email'];
            $_SESSION['role'] = $utilisateur['role'];

            header('Location: dashboard.php');
            exit;

        } else {

            $erreur = "Adresse e-mail ou mot de passe incorrect.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Pharmacie Hospitalière</title>

    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<div class="container">

    <h1>Pharmacie Hospitalière</h1>

    <h2>Connexion</h2>

    <p>Veuillez vous connecter pour accéder au système de gestion de stock.</p>

    <?php if ($erreur !== ''): ?>
        <p style="color:red;font-weight:bold;">
            <?= htmlspecialchars($erreur) ?>
        </p>
    <?php endif; ?>

    <form method="POST">
<?= csrfField() ?>

        <label>Adresse e-mail</label><br>
        <input
            type="email"
            name="email"
            placeholder="Votre adresse e-mail"
            required
        >

        <br><br>

        <label>Mot de passe</label><br>
        <input
            type="password"
            name="mot_de_passe"
            placeholder="Votre mot de passe"
            required
        >

        <br><br>

        <button type="submit">Se connecter</button>

    </form>

</div>

</body>
</html>
