<?php
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
require __DIR__ . '/config/connexion.php';
foreach (['utilisateur','categorie','fournisseur','service','medicament','mouvement_stock'] as $table) {
    if ((int)$pdo->query("SELECT COUNT(*) FROM $table")->fetchColumn() !== 0) {
        exit("Base non vide. Aucun ajout effectué. Utilisez une base de démonstration vide.\n");
    }
}
try {
    $pdo->beginTransaction();
    $s = $pdo->prepare('INSERT INTO utilisateur (nom,email,mot_de_passe,role) VALUES (?,?,?,?)');
    foreach ([['Admin Démo','admin@demo.test','administrateur'],
              ['Pharmacien Démo','pharmacien@demo.test','pharmacien'],
              ['Pharmacien Deux','pharmacien2@demo.test','pharmacien']] as $u)
        $s->execute([$u[0], $u[1], password_hash('DemoStock2026!', PASSWORD_DEFAULT), $u[2]]);
    $s = $pdo->prepare('INSERT INTO categorie (libelle) VALUES (?)');
    foreach (['Série A','Série B','Série C','Série D'] as $c) $s->execute([$c]);
    $s = $pdo->prepare('INSERT INTO fournisseur (nom,telephone,email) VALUES (?,?,?)');
    foreach (['Fournisseur Alpha','Fournisseur Beta','Fournisseur Gamma'] as $i => $nom)
        $s->execute([$nom, null, 'fournisseur'.($i+1).'@demo.test']);
    $s = $pdo->prepare('INSERT INTO service (nom) VALUES (?)');
    foreach (['Urgences démo','Pédiatrie démo','Chirurgie démo','Réanimation démo'] as $nom) $s->execute([$nom]);
    $cats = $pdo->query('SELECT id_categorie FROM categorie ORDER BY id_categorie')->fetchAll(PDO::FETCH_COLUMN);
    $fs = $pdo->query('SELECT id_fournisseur FROM fournisseur ORDER BY id_fournisseur')->fetchAll(PDO::FETCH_COLUMN);
    $ss = $pdo->query('SELECT id_service FROM service ORDER BY id_service')->fetchAll(PDO::FETCH_COLUMN);
    $uid = $pdo->query("SELECT id_utilisateur FROM utilisateur WHERE email='pharmacien@demo.test'")->fetchColumn();
    $med = $pdo->prepare('INSERT INTO medicament
        (nom,dosage,prix,date_peremption,quantite_stock,seuil_alerte,id_categorie,id_fournisseur)
        VALUES (?,?,?,?,?,?,?,?)');
    $mov = $pdo->prepare('INSERT INTO mouvement_stock
        (type_mouvement,quantite,id_medicament,id_utilisateur,id_service,id_fournisseur)
        VALUES (?,?,?,?,?,?)');
    for ($i=1; $i<=20; $i++) {
        $stock = $i === 1 ? 5 : 40+$i;
        $f = $fs[($i-1)%count($fs)];
        $date = date('Y-m-d', strtotime(($i === 1 ? '+15' : '+'.(90+$i*10)).' days'));
        $med->execute([sprintf('Produit fictif %02d',$i), null, 10+$i, $date, $stock, 10, $cats[($i-1)%count($cats)], $f]);
        $id = $pdo->lastInsertId();
        $mov->execute(['entree', $stock+2, $id, $uid, null, $f]);
        $mov->execute(['sortie', 2, $id, $uid, $ss[($i-1)%count($ss)], null]);
    }
    $pdo->commit();
    echo "Jeu fictif créé. Mot de passe de démonstration : DemoStock2026!\n";
} catch (Throwable $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    fwrite(STDERR, "Échec du jeu d’essai.\n");
    exit(1);
}
