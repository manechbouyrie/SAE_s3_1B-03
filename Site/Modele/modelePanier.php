<?php 

class modelePanier {
    function getArticles($userId) {
        global $conn;
        include_once __DIR__ . '/../include/connect.inc.php';

        $panier = new Panier();
        if ($conn instanceof PDO) {
            try {
                $req = 'SELECT PR.*, L.qte FROM Produit PR, Panier P, LignePanier L WHERE PR.IdProduit = L.IdProduit AND P.IdPanier = L.IdPanier AND P.IdUser = :IdUser;';
                $res = $conn->prepare($req);
                $res->execute([':IdUser' => $userId]);
                $lignes = $res->fetchAll(PDO::FETCH_ASSOC);
                foreach ($lignes as $item) {
                    $produit = new Produit(
                        $item['IdProduit'],
                        $item['nom'],
                        $item['prix'],
                        $item['NomCategorie'],
                        $item['Coloris'],
                        $item['Commentaire'],
                        $item['DteAjout'],
                        $item['Matiere'],
                        $item['NbrAchat'],
                        $item['Note'],
                        $item['Stock']
                    );
                    $panier->ajouterArticle($produit, (int) $item['qte']);
                }

                return $panier;
            } catch (PDOException $e) {
                error_log('Erreur lecture panier : ' . $e->getMessage());
            }
        }
        return null;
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

    // Renvoie 'ok', 'stock' (pas assez de stock) ou 'erreur'
    function updateQuantite($userId, $idProduit, $nouvelleQuantite) {
        global $conn;
        include_once __DIR__ . '/../include/connect.inc.php';

        if (!($conn instanceof PDO)) {
            return 'erreur';
        }
        try {
            $res = $conn->prepare('SELECT Stock FROM Produit WHERE IdProduit = :id;');
            $res->execute([':id' => $idProduit]);
            if ($nouvelleQuantite > (int) $res->fetchColumn()) {
                return 'stock';
            }

            $req = 'UPDATE LignePanier SET qte = :quantite WHERE IdPanier = (SELECT IdPanier FROM Panier WHERE IdUser = :IdUser) AND IdProduit = :IdProduit;';
            $conn->prepare($req)->execute([':quantite' => $nouvelleQuantite, ':IdUser' => $userId, ':IdProduit' => $idProduit]);
            return 'ok';
        } catch (PDOException $e) {
            error_log('Erreur panier : ' . $e->getMessage());
            return 'erreur';
        }
    }

    function removeArticle($userId, $idProduit) {
        global $conn;
        include_once __DIR__ . '/../include/connect.inc.php';

        if ($conn instanceof PDO) {
            try {
                $req = 'DELETE FROM LignePanier WHERE IdPanier = (SELECT IdPanier FROM Panier WHERE IdUser = :IdUser) AND IdProduit = :IdProduit;';
                $res = $conn->prepare($req);
                $res->execute([':IdUser' => $userId, ':IdProduit' => $idProduit]);
                return true;
            } catch (PDOException $e) {
                error_log('Erreur panier : ' . $e->getMessage());
                return false;
            }
        }
        return true;
    }

    public function viderPanier($userId) {
        global $conn;
        include_once __DIR__ . '/../include/connect.inc.php';

        if ($conn instanceof PDO) {
            try {
                $req = 'DELETE FROM LignePanier WHERE IdPanier = (SELECT IdPanier FROM Panier WHERE IdUser = :IdUser);';
                $res = $conn->prepare($req);
                $res->execute([':IdUser' => $userId]);
                return true;
            } catch (PDOException $e) {
                error_log('Erreur panier : ' . $e->getMessage());
                return false;
            }
        }
        return true;
    }

    public function getProduitById($id) {
        global $conn;
        include_once __DIR__ . '/../include/connect.inc.php';
        if (!($conn instanceof PDO)) { return null; }
        try {
            $res = $conn->prepare('SELECT * FROM Produit WHERE IdProduit = :id;');
            $res->execute([':id' => $id]);
            $item = $res->fetch(PDO::FETCH_ASSOC);
            if ($item === false) { return null; }
            return new Produit($item['IdProduit'], $item['nom'], $item['prix'], $item['NomCategorie'], $item['Coloris'], $item['Commentaire'], $item['DteAjout'], $item['Matiere'], $item['NbrAchat'], $item['Note'], $item['Stock']);
        } catch (PDOException $e) {
            return null;
        }
    }
}