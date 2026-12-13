USE BD_Spinova;
SET NAMES utf8mb4;

-- 1. Volumes demandes par le sujet
SELECT (SELECT COUNT(*) FROM Produit) AS produits,
       (SELECT COUNT(DISTINCT IdPack) FROM Composition) AS composes,
       (SELECT COUNT(*) FROM ProduitApparente) AS apparentes,
       (SELECT COUNT(*) FROM `User`) AS clients,
       (SELECT COUNT(DISTINCT LEFT(codePostal, 2)) FROM Adresse) AS departements,
       (SELECT COUNT(*) FROM Categorie WHERE ParentCategorie IS NULL) AS categories,
       (SELECT COUNT(*) FROM Regroupement) AS regroupements,
       (SELECT COUNT(*) FROM Commande) AS commandes,
       (SELECT COUNT(*) FROM Avis WHERE reponse IS NOT NULL) AS avis_avec_reponse,
       (SELECT COUNT(*) FROM Carte) AS cartes;

-- 2. Nombre moyen de produits differents par commande
SELECT ROUND(AVG(nb), 2) AS moyenne_lignes
FROM (SELECT COUNT(*) AS nb FROM LigneCommande GROUP BY numeroCommande) t;

-- 3. Hierarchie des categories sur 3 niveaux
SELECT c1.NomCategorie AS niveau1, c2.NomCategorie AS niveau2, c3.NomCategorie AS niveau3
FROM Categorie c1
JOIN Categorie c2 ON c2.ParentCategorie = c1.NomCategorie
LEFT JOIN Categorie c3 ON c3.ParentCategorie = c2.NomCategorie
WHERE c1.ParentCategorie IS NULL
ORDER BY niveau1, niveau2, niveau3;

-- 4. Contenu et prix des packs
SELECT p.nom AS pack, p.prix AS prix_pack, SUM(c.qte * x.prix) AS prix_separe,
       GROUP_CONCAT(x.nom SEPARATOR ' + ') AS contenu
FROM Composition c
JOIN Produit p ON p.IdProduit = c.IdPack
JOIN Produit x ON x.IdProduit = c.IdProduit
GROUP BY p.IdProduit, p.nom, p.prix;

-- 5. Produits en solde
SELECT p.nom, p.Coloris, p.prix
FROM Produit p
JOIN ProduitRegroupement pr ON pr.IdProduit = p.IdProduit
JOIN Regroupement r ON r.IdRegroupement = pr.IdRegroupement
WHERE r.libelle = 'Soldes';

-- 6. Ruptures de stock
SELECT IdProduit, nom, Stock FROM Produit WHERE Stock = 0;

-- 7. Dix meilleures ventes
SELECT nom, NbrAchat, Note FROM Produit ORDER BY NbrAchat DESC, nom LIMIT 10;

-- 8. Chiffre d'affaires par client (dix premiers)
SELECT u.IdUser, u.nom, u.prenom, COUNT(*) AS nb_commandes, SUM(r.montant) AS total
FROM `User` u
JOIN Commande c ON c.IdUser = u.IdUser
JOIN Reglement r ON r.numeroCommande = c.numeroCommande AND r.statutPaiement = 'VALIDE'
GROUP BY u.IdUser, u.nom, u.prenom
ORDER BY total DESC LIMIT 10;

-- 9. Clients sans commande
SELECT u.IdUser, u.nom, u.prenom
FROM `User` u LEFT JOIN Commande c ON c.IdUser = u.IdUser
WHERE c.numeroCommande IS NULL;

-- 10. Avis et reponses
SELECT p.nom, a.etoile, a.Commentaire, a.reponse
FROM Avis a JOIN Produit p ON p.IdProduit = a.IdProduit
ORDER BY p.nom;

-- 11. Verification : montant regle different du total de la commande (doit etre vide)
SELECT r.numeroCommande, r.montant, SUM(l.qte * l.prixUnitaire) AS total
FROM Reglement r JOIN LigneCommande l ON l.numeroCommande = r.numeroCommande
GROUP BY r.IdReglement, r.numeroCommande, r.montant
HAVING r.montant <> total;
