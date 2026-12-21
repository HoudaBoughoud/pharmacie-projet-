-- Démonstration uniquement. Importer après database.sql dans une base vide.
-- Changer les mots de passe des comptes avant de rendre le site public.
START TRANSACTION;
INSERT INTO utilisateur (id_utilisateur,nom,email,mot_de_passe,role) VALUES
(1,'Admin Demo','admin@demo.test','$2y$10$.a9QqHJqxugHPD4ZI0ckIeclNCP7e1ebKLPLHck/nxwCC21AQuY7S','administrateur'),
(2,'Pharmacien Demo','pharmacien@demo.test','$2y$10$.a9QqHJqxugHPD4ZI0ckIeclNCP7e1ebKLPLHck/nxwCC21AQuY7S','pharmacien'),
(3,'Pharmacien Deux','pharmacien2@demo.test','$2y$10$.a9QqHJqxugHPD4ZI0ckIeclNCP7e1ebKLPLHck/nxwCC21AQuY7S','pharmacien');
INSERT INTO categorie (id_categorie,libelle) VALUES (1,'Serie 1'),(2,'Serie 2'),(3,'Serie 3'),(4,'Serie 4');
INSERT INTO fournisseur (id_fournisseur,nom) VALUES (1,'Fournisseur Demo 1'),(2,'Fournisseur Demo 2'),(3,'Fournisseur Demo 3');
INSERT INTO service (id_service,nom) VALUES (1,'Service Demo 1'),(2,'Service Demo 2'),(3,'Service Demo 3'),(4,'Service Demo 4');
INSERT INTO medicament (id_medicament,nom,prix,date_peremption,quantite_stock,seuil_alerte,id_categorie,id_fournisseur) VALUES (1,'Produit fictif 01',11,DATE_ADD(CURDATE(), INTERVAL 15 DAY),5,10,1,1);
INSERT INTO mouvement_stock (type_mouvement,quantite,id_medicament,id_utilisateur,id_service,id_fournisseur) VALUES ('entree',7,1,2,NULL,1),('sortie',2,1,2,1,NULL);
INSERT INTO medicament (id_medicament,nom,prix,date_peremption,quantite_stock,seuil_alerte,id_categorie,id_fournisseur) VALUES (2,'Produit fictif 02',12,DATE_ADD(CURDATE(), INTERVAL 110 DAY),42,10,2,2);
INSERT INTO mouvement_stock (type_mouvement,quantite,id_medicament,id_utilisateur,id_service,id_fournisseur) VALUES ('entree',44,2,2,NULL,2),('sortie',2,2,2,2,NULL);
INSERT INTO medicament (id_medicament,nom,prix,date_peremption,quantite_stock,seuil_alerte,id_categorie,id_fournisseur) VALUES (3,'Produit fictif 03',13,DATE_ADD(CURDATE(), INTERVAL 120 DAY),43,10,3,3);
INSERT INTO mouvement_stock (type_mouvement,quantite,id_medicament,id_utilisateur,id_service,id_fournisseur) VALUES ('entree',45,3,2,NULL,3),('sortie',2,3,2,3,NULL);
INSERT INTO medicament (id_medicament,nom,prix,date_peremption,quantite_stock,seuil_alerte,id_categorie,id_fournisseur) VALUES (4,'Produit fictif 04',14,DATE_ADD(CURDATE(), INTERVAL 130 DAY),44,10,4,1);
INSERT INTO mouvement_stock (type_mouvement,quantite,id_medicament,id_utilisateur,id_service,id_fournisseur) VALUES ('entree',46,4,2,NULL,1),('sortie',2,4,2,4,NULL);
INSERT INTO medicament (id_medicament,nom,prix,date_peremption,quantite_stock,seuil_alerte,id_categorie,id_fournisseur) VALUES (5,'Produit fictif 05',15,DATE_ADD(CURDATE(), INTERVAL 140 DAY),45,10,1,2);
INSERT INTO mouvement_stock (type_mouvement,quantite,id_medicament,id_utilisateur,id_service,id_fournisseur) VALUES ('entree',47,5,2,NULL,2),('sortie',2,5,2,1,NULL);
INSERT INTO medicament (id_medicament,nom,prix,date_peremption,quantite_stock,seuil_alerte,id_categorie,id_fournisseur) VALUES (6,'Produit fictif 06',16,DATE_ADD(CURDATE(), INTERVAL 150 DAY),46,10,2,3);
INSERT INTO mouvement_stock (type_mouvement,quantite,id_medicament,id_utilisateur,id_service,id_fournisseur) VALUES ('entree',48,6,2,NULL,3),('sortie',2,6,2,2,NULL);
INSERT INTO medicament (id_medicament,nom,prix,date_peremption,quantite_stock,seuil_alerte,id_categorie,id_fournisseur) VALUES (7,'Produit fictif 07',17,DATE_ADD(CURDATE(), INTERVAL 160 DAY),47,10,3,1);
INSERT INTO mouvement_stock (type_mouvement,quantite,id_medicament,id_utilisateur,id_service,id_fournisseur) VALUES ('entree',49,7,2,NULL,1),('sortie',2,7,2,3,NULL);
INSERT INTO medicament (id_medicament,nom,prix,date_peremption,quantite_stock,seuil_alerte,id_categorie,id_fournisseur) VALUES (8,'Produit fictif 08',18,DATE_ADD(CURDATE(), INTERVAL 170 DAY),48,10,4,2);
INSERT INTO mouvement_stock (type_mouvement,quantite,id_medicament,id_utilisateur,id_service,id_fournisseur) VALUES ('entree',50,8,2,NULL,2),('sortie',2,8,2,4,NULL);
INSERT INTO medicament (id_medicament,nom,prix,date_peremption,quantite_stock,seuil_alerte,id_categorie,id_fournisseur) VALUES (9,'Produit fictif 09',19,DATE_ADD(CURDATE(), INTERVAL 180 DAY),49,10,1,3);
INSERT INTO mouvement_stock (type_mouvement,quantite,id_medicament,id_utilisateur,id_service,id_fournisseur) VALUES ('entree',51,9,2,NULL,3),('sortie',2,9,2,1,NULL);
INSERT INTO medicament (id_medicament,nom,prix,date_peremption,quantite_stock,seuil_alerte,id_categorie,id_fournisseur) VALUES (10,'Produit fictif 10',20,DATE_ADD(CURDATE(), INTERVAL 190 DAY),50,10,2,1);
INSERT INTO mouvement_stock (type_mouvement,quantite,id_medicament,id_utilisateur,id_service,id_fournisseur) VALUES ('entree',52,10,2,NULL,1),('sortie',2,10,2,2,NULL);
INSERT INTO medicament (id_medicament,nom,prix,date_peremption,quantite_stock,seuil_alerte,id_categorie,id_fournisseur) VALUES (11,'Produit fictif 11',21,DATE_ADD(CURDATE(), INTERVAL 200 DAY),51,10,3,2);
INSERT INTO mouvement_stock (type_mouvement,quantite,id_medicament,id_utilisateur,id_service,id_fournisseur) VALUES ('entree',53,11,2,NULL,2),('sortie',2,11,2,3,NULL);
INSERT INTO medicament (id_medicament,nom,prix,date_peremption,quantite_stock,seuil_alerte,id_categorie,id_fournisseur) VALUES (12,'Produit fictif 12',22,DATE_ADD(CURDATE(), INTERVAL 210 DAY),52,10,4,3);
INSERT INTO mouvement_stock (type_mouvement,quantite,id_medicament,id_utilisateur,id_service,id_fournisseur) VALUES ('entree',54,12,2,NULL,3),('sortie',2,12,2,4,NULL);
INSERT INTO medicament (id_medicament,nom,prix,date_peremption,quantite_stock,seuil_alerte,id_categorie,id_fournisseur) VALUES (13,'Produit fictif 13',23,DATE_ADD(CURDATE(), INTERVAL 220 DAY),53,10,1,1);
INSERT INTO mouvement_stock (type_mouvement,quantite,id_medicament,id_utilisateur,id_service,id_fournisseur) VALUES ('entree',55,13,2,NULL,1),('sortie',2,13,2,1,NULL);
INSERT INTO medicament (id_medicament,nom,prix,date_peremption,quantite_stock,seuil_alerte,id_categorie,id_fournisseur) VALUES (14,'Produit fictif 14',24,DATE_ADD(CURDATE(), INTERVAL 230 DAY),54,10,2,2);
INSERT INTO mouvement_stock (type_mouvement,quantite,id_medicament,id_utilisateur,id_service,id_fournisseur) VALUES ('entree',56,14,2,NULL,2),('sortie',2,14,2,2,NULL);
INSERT INTO medicament (id_medicament,nom,prix,date_peremption,quantite_stock,seuil_alerte,id_categorie,id_fournisseur) VALUES (15,'Produit fictif 15',25,DATE_ADD(CURDATE(), INTERVAL 240 DAY),55,10,3,3);
INSERT INTO mouvement_stock (type_mouvement,quantite,id_medicament,id_utilisateur,id_service,id_fournisseur) VALUES ('entree',57,15,2,NULL,3),('sortie',2,15,2,3,NULL);
INSERT INTO medicament (id_medicament,nom,prix,date_peremption,quantite_stock,seuil_alerte,id_categorie,id_fournisseur) VALUES (16,'Produit fictif 16',26,DATE_ADD(CURDATE(), INTERVAL 250 DAY),56,10,4,1);
INSERT INTO mouvement_stock (type_mouvement,quantite,id_medicament,id_utilisateur,id_service,id_fournisseur) VALUES ('entree',58,16,2,NULL,1),('sortie',2,16,2,4,NULL);
INSERT INTO medicament (id_medicament,nom,prix,date_peremption,quantite_stock,seuil_alerte,id_categorie,id_fournisseur) VALUES (17,'Produit fictif 17',27,DATE_ADD(CURDATE(), INTERVAL 260 DAY),57,10,1,2);
INSERT INTO mouvement_stock (type_mouvement,quantite,id_medicament,id_utilisateur,id_service,id_fournisseur) VALUES ('entree',59,17,2,NULL,2),('sortie',2,17,2,1,NULL);
INSERT INTO medicament (id_medicament,nom,prix,date_peremption,quantite_stock,seuil_alerte,id_categorie,id_fournisseur) VALUES (18,'Produit fictif 18',28,DATE_ADD(CURDATE(), INTERVAL 270 DAY),58,10,2,3);
INSERT INTO mouvement_stock (type_mouvement,quantite,id_medicament,id_utilisateur,id_service,id_fournisseur) VALUES ('entree',60,18,2,NULL,3),('sortie',2,18,2,2,NULL);
INSERT INTO medicament (id_medicament,nom,prix,date_peremption,quantite_stock,seuil_alerte,id_categorie,id_fournisseur) VALUES (19,'Produit fictif 19',29,DATE_ADD(CURDATE(), INTERVAL 280 DAY),59,10,3,1);
INSERT INTO mouvement_stock (type_mouvement,quantite,id_medicament,id_utilisateur,id_service,id_fournisseur) VALUES ('entree',61,19,2,NULL,1),('sortie',2,19,2,3,NULL);
INSERT INTO medicament (id_medicament,nom,prix,date_peremption,quantite_stock,seuil_alerte,id_categorie,id_fournisseur) VALUES (20,'Produit fictif 20',30,DATE_ADD(CURDATE(), INTERVAL 290 DAY),60,10,4,2);
INSERT INTO mouvement_stock (type_mouvement,quantite,id_medicament,id_utilisateur,id_service,id_fournisseur) VALUES ('entree',62,20,2,NULL,2),('sortie',2,20,2,4,NULL);
COMMIT;
