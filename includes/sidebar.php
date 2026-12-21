<?php
$role = $_SESSION['role'] ?? '';
?>

<aside class="sidebar">

    <div class="sidebar-header">
        <h2>Pharmacie</h2>
        <p>Gestion hospitalière</p>
    </div>

    <nav class="sidebar-nav">

        <a href="<?= htmlspecialchars(APP_BASE, ENT_QUOTES, 'UTF-8') ?>/dashboard.php">
            Tableau de bord
        </a>

        <a href="<?= htmlspecialchars(APP_BASE, ENT_QUOTES, 'UTF-8') ?>/medicaments/liste.php">
            Médicaments
        </a>

        <?php if ($role === 'pharmacien'): ?>
        <a href="<?= htmlspecialchars(APP_BASE, ENT_QUOTES, 'UTF-8') ?>/mouvements/entree.php">
            Entrée de stock
        </a>

        <a href="<?= htmlspecialchars(APP_BASE, ENT_QUOTES, 'UTF-8') ?>/mouvements/sortie.php">
            Sortie de stock
        </a>

        <?php endif; ?>
        <a href="<?= htmlspecialchars(APP_BASE, ENT_QUOTES, 'UTF-8') ?>/mouvements/historique.php">
            Historique des mouvements
        </a>

        <a href="<?= htmlspecialchars(APP_BASE, ENT_QUOTES, 'UTF-8') ?>/alertes/index.php">
            Alertes de stock
        </a>

        <?php if ($role === 'administrateur'): ?>

            <a href="<?= htmlspecialchars(APP_BASE, ENT_QUOTES, 'UTF-8') ?>/admin/utilisateurs.php">
                Gestion des utilisateurs
            </a>

            <a href="<?= htmlspecialchars(APP_BASE, ENT_QUOTES, 'UTF-8') ?>/admin/referentiels.php">Référentiels</a>
            <a href="<?= htmlspecialchars(APP_BASE, ENT_QUOTES, 'UTF-8') ?>/historique_suppression.php">
                Historique des suppressions
            </a>

        <?php endif; ?>

        <form method="post" action="<?= htmlspecialchars(APP_BASE, ENT_QUOTES, 'UTF-8') ?>/logout.php">
            <?= csrfField() ?>
            <button type="submit" class="logout-link">Déconnexion</button>
        </form>

    </nav>

</aside>
<script src="<?= htmlspecialchars(APP_BASE, ENT_QUOTES, 'UTF-8') ?>/assets/js/script.js" defer></script>