-- Sélectionner la base du projet avant exécution.

-- Stock faible
SELECT nom, quantite_stock, seuil_alerte FROM medicament
WHERE actif = 1 AND quantite_stock <= seuil_alerte;

-- Péremption dépassée ou dans les 30 jours
SELECT nom, date_peremption FROM medicament
WHERE actif = 1 AND date_peremption <= DATE_ADD(CURDATE(), INTERVAL 30 DAY);

-- Historique détaillé
SELECT m.id_mouvement, m.type_mouvement, m.quantite, m.date_mouvement,
       med.nom AS medicament, u.nom AS utilisateur, s.nom AS service, f.nom AS fournisseur
FROM mouvement_stock m
JOIN medicament med ON med.id_medicament = m.id_medicament
JOIN utilisateur u ON u.id_utilisateur = m.id_utilisateur
LEFT JOIN service s ON s.id_service = m.id_service
LEFT JOIN fournisseur f ON f.id_fournisseur = m.id_fournisseur
ORDER BY m.date_mouvement DESC, m.id_mouvement DESC;

-- Quantités sorties par service
SELECT s.id_service, s.nom, SUM(m.quantite) AS total_sorties
FROM service s JOIN mouvement_stock m ON m.id_service = s.id_service
WHERE m.type_mouvement = 'sortie' GROUP BY s.id_service, s.nom;

-- Valeur du stock par catégorie
SELECT c.id_categorie, c.libelle, COALESCE(SUM(m.prix * m.quantite_stock), 0) AS valeur
FROM categorie c LEFT JOIN medicament m ON m.id_categorie = c.id_categorie AND m.actif = 1
GROUP BY c.id_categorie, c.libelle;

SELECT * FROM v_alertes;
