<?php
class modeleConnexion {
    
    public function getCompteByEmail($email, $mot_de_passe) {
        global $conn;
        include_once __DIR__ . '/../include/connect.inc.php';
        if (!($conn instanceof PDO)) {
            return null;
        }
        try {
            $res = $conn->prepare('SELECT * FROM `User` WHERE mail = :email;');
            $res->execute([':email' => $email]);
            $item = $res->fetch(PDO::FETCH_ASSOC);

            if ($item && password_verify($mot_de_passe, $item['mdp'])) {
                return new Compte($item['IdUser'], $item['nom'], $item['prenom'], $item['mail'], $item['num'], $item['PtsFidelite']);
            }
            return null;
        } catch (PDOException $e) {
            error_log('Erreur connexion : ' . $e->getMessage());
            return null;
        }
    }

    public function addCompte($nom, $prenom, $email, $numeroTelephone, $mot_de_passe) {
        global $conn;
        include_once __DIR__ . '/../include/connect.inc.php';
        if (!($conn instanceof PDO)) {
            return false;
        }
        try {
            $req = 'INSERT INTO `User` (nom, prenom, mail, num, mdp) VALUES (:nom, :prenom, :email, :num, :mdp);';
            $res = $conn->prepare($req);
            $res->execute([
                ':nom' => $nom,
                ':prenom' => $prenom,
                ':email' => $email,
                ':num' => $numeroTelephone,
                ':mdp' => password_hash($mot_de_passe, PASSWORD_DEFAULT)
            ]);
            return (int) $conn->lastInsertId();
        } catch (PDOException $e) {
            error_log('Erreur inscription : ' . $e->getMessage());
            return false;
        }
    }

    public function addAdresse($idUser, $rue, $ville, $codePostal, $pays) {
        global $conn;
        include_once __DIR__ . '/../include/connect.inc.php';
        if (!($conn instanceof PDO)) {
            return false;
        }
        try {
            $req = 'INSERT INTO Adresse (IdUser, libelle, rue, codePostal, ville, pays) VALUES (:idUser, :libelle, :rue, :codePostal, :ville, :pays);';
            $res = $conn->prepare($req);
            $res->execute([
                ':idUser' => $idUser,
                ':libelle' => 'Domicile',
                ':rue' => $rue,
                ':codePostal' => $codePostal,
                ':ville' => $ville,
                ':pays' => $pays !== '' ? $pays : 'France'
            ]);
            return true;
        } catch (PDOException $e) {
            error_log('Erreur adresse : ' . $e->getMessage());
            return false;
        }
    }

    // Renvoie 'ok', 'stock' (pas assez de stock), 'introuvable' ou 'erreur'
    public function ajouterArticle($userId, $idProduit, $quantite = 1) {
        global $conn;
        include_once __DIR__ . '/../include/connect.inc.php';

        if (!($conn instanceof PDO)) {
            return 'erreur';
        }
        try {
            $conn->beginTransaction();

            // 1. Le produit existe-t-il, et quel est son stock ?
            $res = $conn->prepare('SELECT Stock FROM Produit WHERE IdProduit = :id;');
            $res->execute([':id' => $idProduit]);
            $stock = $res->fetchColumn();
            if ($stock === false) {
                $conn->rollBack();
                return 'introuvable';
            }

            // 2. Le panier de l'utilisateur (on le crée s'il n'existe pas)
            $conn->prepare('INSERT IGNORE INTO Panier (IdUser) VALUES (:u);')->execute([':u' => $userId]);
            $res = $conn->prepare('SELECT IdPanier FROM Panier WHERE IdUser = :u;');
            $res->execute([':u' => $userId]);
            $idPanier = $res->fetchColumn();

            // 3. Quantité déjà dans le panier pour ce produit
            $res = $conn->prepare('SELECT qte FROM LignePanier WHERE IdPanier = :p AND IdProduit = :id;');
            $res->execute([':p' => $idPanier, ':id' => $idProduit]);
            $deja = (int) $res->fetchColumn();

            // 4. On refuse si on dépasse le stock
            if ($deja + $quantite > (int) $stock) {
                $conn->rollBack();
                return 'stock';
            }

            // 5. On ajoute la ligne, ou on augmente la quantité si elle existe déjà
            $req = 'INSERT INTO LignePanier (IdPanier, IdProduit, qte) VALUES (:p, :id, :q) ON DUPLICATE KEY UPDATE qte = qte + :q2;';
            $conn->prepare($req)->execute([':p' => $idPanier, ':id' => $idProduit, ':q' => $quantite, ':q2' => $quantite]);

            $conn->commit();
            return 'ok';
        } catch (PDOException $e) {
            if ($conn->inTransaction()) {
                $conn->rollBack();
            }
            error_log('Erreur ajout panier : ' . $e->getMessage());
            return 'erreur';
        }
    }

}