<?php
// Migration additive pour une base existante. Exécution en ligne de commande uniquement.
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
require __DIR__ . '/config/connexion.php';
function colonneExiste(PDO $pdo, string $table, string $colonne): bool {
    $s = $pdo->prepare('SELECT COUNT(*) FROM information_schema.COLUMNS
        WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND COLUMN_NAME = ?');
    $s->execute([$table, $colonne]);
    return (bool)$s->fetchColumn();
}
if (!colonneExiste($pdo, 'utilisateur', 'actif'))
    $pdo->exec('ALTER TABLE utilisateur ADD COLUMN actif TINYINT(1) NOT NULL DEFAULT 1');
if (!colonneExiste($pdo, 'medicament', 'actif'))
    $pdo->exec('ALTER TABLE medicament ADD COLUMN actif TINYINT(1) NOT NULL DEFAULT 1');
if (!colonneExiste($pdo, 'mouvement_stock', 'id_fournisseur'))
    $pdo->exec('ALTER TABLE mouvement_stock ADD COLUMN id_fournisseur INT NULL');
$s = $pdo->query("SELECT COUNT(*) FROM information_schema.KEY_COLUMN_USAGE
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'mouvement_stock'
    AND COLUMN_NAME = 'id_fournisseur' AND REFERENCED_TABLE_NAME = 'fournisseur'");
if (!(int)$s->fetchColumn())
    $pdo->exec('ALTER TABLE mouvement_stock ADD CONSTRAINT fk_mouvement_fournisseur
        FOREIGN KEY (id_fournisseur) REFERENCES fournisseur(id_fournisseur)');
$pdo->exec('CREATE TABLE IF NOT EXISTS historique_suppression (
    id_suppression INT AUTO_INCREMENT PRIMARY KEY, id_medicament INT NULL,
    nom_medicament VARCHAR(150) NOT NULL, dosage VARCHAR(50) NULL, prix DECIMAL(8,2) NULL,
    quantite_stock INT NULL, date_peremption DATE NULL,
    date_suppression DATETIME DEFAULT CURRENT_TIMESTAMP, INDEX idx_date_suppression (date_suppression)
) ENGINE=InnoDB');
$pdo->exec('CREATE OR REPLACE VIEW v_alertes AS
    SELECT id_medicament, nom, quantite_stock, seuil_alerte, date_peremption,
    (quantite_stock <= seuil_alerte) AS stock_faible,
    (date_peremption <= DATE_ADD(CURDATE(), INTERVAL 30 DAY)) AS alerte_peremption
    FROM medicament WHERE actif = 1 AND
    (quantite_stock <= seuil_alerte OR date_peremption <= DATE_ADD(CURDATE(), INTERVAL 30 DAY))');
echo "Migration terminée.\n";
