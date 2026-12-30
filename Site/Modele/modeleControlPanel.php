<?php
class modeleControlPanel {

    public function getCategories() {
        global $conn;
        include_once __DIR__ . '/../include/connect.inc.php';
        if (!($conn instanceof PDO)) {
            return [];
        }
        try {
            $res = $conn->query('SELECT NomCategorie FROM Categorie ORDER BY NomCategorie;');
            return $res->fetchAll(PDO::FETCH_COLUMN);
        } catch (PDOException $e) {
            error_log('Erreur catégories : ' . $e->getMessage());
            return [];
        }
    }

    public function ajouter_produit($nom, $prix, $stock, $categorie, $coloris, $stockMin, $stockMax, $commentaire, $matiere, $taille, $poids, $vitesse, $degats){
        global $conn;
        include_once __DIR__ . '/../include/connect.inc.php';
        if (!($conn instanceof PDO)) {
            return false;
        }
        try {
            $req = 'INSERT INTO Produit (nom, prix, Stock, NomCategorie, Coloris, stockMin, stockMax, Commentaire, Matiere, taille, poids, vitesse, degats, DteAjout)
                    VALUES (:nom, :prix, :stock, :categorie, :coloris, :stockMin, :stockMax, :commentaire, :matiere, :taille, :poids, :vitesse, :degats, CURDATE());';
            $res = $conn->prepare($req);
            $res->execute([
                ':nom' => $nom,
                ':prix' => $prix,
                ':stock' => $stock,
                ':categorie' => $categorie,
                ':coloris' => $coloris,
                ':stockMin' => $stockMin,
                ':stockMax' => $stockMax,
                ':commentaire' => $commentaire,
                ':matiere' => $matiere,
                ':taille' => $taille,
                ':poids' => $poids,
                ':vitesse' => $vitesse,
                ':degats' => $degats
            ]);
            return true;
        } catch (PDOException $e) {
            error_log('Erreur ajout produit : ' . $e->getMessage());
            return false;
        }
    }

    public function getProduits() {
        global $conn;
        include_once __DIR__ . '/../include/connect.inc.php';
        if (!($conn instanceof PDO)) {
            return [];
        }
        try {
            $res = $conn->query('SELECT IdProduit AS Id, nom FROM Produit ORDER BY nom;');
            return $res->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log('Erreur produits : ' . $e->getMessage());
            return [];
        }
    }

    public function getRegroupements() {
        global $conn;
        include_once __DIR__ . '/../include/connect.inc.php';
        if (!($conn instanceof PDO)) {
            return [];
        }
        try {
            $res = $conn->query('SELECT IdRegroupement, libelle FROM Regroupement ORDER BY libelle;');
            return $res->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log('Erreur regroupements : ' . $e->getMessage());
            return [];
        }
    }

    public function ajouter_categorie($nom, $parent) {
        global $conn;
        include_once __DIR__ . '/../include/connect.inc.php';
        if (!($conn instanceof PDO)) {
            return false;
        }
        try {
            $req = 'INSERT INTO Categorie (NomCategorie, ParentCategorie) VALUES (:nom, :parent);';
            $res = $conn->prepare($req);
            $res->execute([':nom' => $nom, ':parent' => $parent]);
            return true;
        } catch (PDOException $e) {
            error_log('Erreur ajout catégorie : ' . $e->getMessage());
            return false;
        }
    }

    public function rechercher_utilisateur($recherche) {
        global $conn;
        include_once __DIR__ . '/../include/connect.inc.php';
        if (!($conn instanceof PDO)) {
            return [];
        }
        try {
            // Jamais de SELECT * : le mot de passe haché ne doit pas sortir
            $req = "SELECT IdUser AS id, CONCAT(prenom, ' ', nom) AS nom, mail AS email FROM `User`
                    WHERE CONCAT(prenom, ' ', nom) LIKE :nom OR mail LIKE :mail ORDER BY nom LIMIT 50;";
            $res = $conn->prepare($req);
            $res->execute([':nom' => "%$recherche%", ':mail' => "%$recherche%"]);
            return $res->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log('Erreur recherche utilisateur : ' . $e->getMessage());
            return [];
        }
    }

    public function creer_regroupement($libelle) {
        global $conn;
        include_once __DIR__ . '/../include/connect.inc.php';
        if (!($conn instanceof PDO)) {
            return false;
        }
        try {
            $req = 'INSERT INTO Regroupement (libelle) VALUES (:libelle);';
            $res = $conn->prepare($req);
            $res->execute([':libelle' => $libelle]);
            return true;
        } catch (PDOException $e) {
            error_log('Erreur regroupement : ' . $e->getMessage());
            return false;
        }
    }

    public function lier_produit_regroupement($idProduit, $idRegroupement) {
        global $conn;
        include_once __DIR__ . '/../include/connect.inc.php';
        if (!($conn instanceof PDO)) {
            return false;
        }
        try {
            $req = 'INSERT INTO ProduitRegroupement (IdProduit, IdRegroupement) VALUES (:idProduit, :idRegroupement);';
            $res = $conn->prepare($req);
            $res->execute([':idProduit' => $idProduit, ':idRegroupement' => $idRegroupement]);
            return true;
        } catch (PDOException $e) {
            error_log('Erreur association regroupement : ' . $e->getMessage());
            return false;
        }
    }

    public function ajouter_composition($idPack, $idProduit, $qte) {
        global $conn;
        include_once __DIR__ . '/../include/connect.inc.php';
        if (!($conn instanceof PDO)) {
            return false;
        }
        try {
            $req = 'INSERT INTO Composition (IdPack, IdProduit, qte) VALUES (:idPack, :idProduit, :qte);';
            $res = $conn->prepare($req);
            $res->execute([':idPack' => $idPack, ':idProduit' => $idProduit, ':qte' => $qte]);
            return true;
        } catch (PDOException $e) {
            error_log('Erreur composition : ' . $e->getMessage());
            return false;
        }
    }

    public function lier_produits_apparentes($idProduit1, $idProduit2) {
        global $conn;
        include_once __DIR__ . '/../include/connect.inc.php';
        if (!($conn instanceof PDO)) {
            return false;
        }
        try {
            $req = 'INSERT INTO ProduitApparente (IdProduit1, IdProduit2) VALUES (:idProduit1, :idProduit2);';
            $res = $conn->prepare($req);
            $res->execute([':idProduit1' => $idProduit1, ':idProduit2' => $idProduit2]);
            return true;
        } catch (PDOException $e) {
            error_log('Erreur produits apparentés : ' . $e->getMessage());
            return false;
        }
    }

    // Renvoie 'ok', 'commandes' (suppression bloquée) ou 'erreur'
    public function supprimer_utilisateur($idUser) {
        global $conn;
        include_once __DIR__ . '/../include/connect.inc.php';
        if (!($conn instanceof PDO)) {
            return 'erreur';
        }
        try {
            $conn->beginTransaction();

            // Verrouille le client : aucune commande ne peut être créée pendant la vérification
            $res = $conn->prepare('SELECT IdUser FROM `User` WHERE IdUser = :id FOR UPDATE;');
            $res->execute([':id' => $idUser]);

            $res = $conn->prepare("SELECT COUNT(*) FROM Commande WHERE IdUser = :id AND Etat NOT IN ('LIVRE', 'FINI');");
            $res->execute([':id' => $idUser]);
            if ($res->fetchColumn() > 0) {
                $conn->rollBack();
                return 'commandes';
            }

            // Panier, adresses et carte partent en cascade ; les commandes terminées restent, sans client
            $res = $conn->prepare('DELETE FROM `User` WHERE IdUser = :id;');
            $res->execute([':id' => $idUser]);
            $conn->commit();
            return $res->rowCount() === 1 ? 'ok' : 'erreur';
        } catch (PDOException $e) {
            if ($conn->inTransaction()) {
                $conn->rollBack();
            }
            // 23000 : la clé étrangère des commandes bloque la suppression
            if ($e->getCode() === '23000') {
                return 'commandes';
            }
            error_log('Erreur suppression utilisateur : ' . $e->getMessage());
            return 'erreur';
        }
    }
}
?>
