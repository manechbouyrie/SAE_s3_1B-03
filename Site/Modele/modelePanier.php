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
                foreach ($this->getPlaceholderItems() as $item) {
                    $panier->ajouterArticle($item, 1);
                }
                return $panier;
            }
            return null;
        }
        foreach ($this->getPlaceholderItems() as $item) {
                    $panier->ajouterArticle($item, 1);
                }
                return $panier;
        return $panier;
    }

    private function getPlaceholderItems(){
        return [
            new Produit(1, 'Ballon d’entraînement', 24.90, 'Initiation', 'Bleu / Rose', 'Un ballon souple idéal pour débuter.', '2026-01-15', 'PVC', 18, 4.8, 12),
            new Produit(2, 'Ruban compétition 6 m', 18.50, 'Competition', 'Rose', 'Ruban léger pour les enchaînements.', '2026-02-02', 'Satin', 11, 4.6, 8),
            new Produit(3, 'Corde de gymnastique', 12.90, 'Initiation', 'Jaune', 'Corde facile à ajuster pour l’entraînement.', '2026-02-12', 'Nylon', 24, 4.5, 15),
            new Produit(4, 'Massues de gymnastique', 29.90, 'Collection', 'Violet', 'Paire de massues équilibrées et résistantes.', '2026-03-01', 'Plastique', 9, 4.7, 6),
            new Produit(5, 'Housse de transport', 14.90, 'Accessoires', 'Noir', 'Housse pratique pour transporter vos accessoires.', '2026-03-10', 'Polyester', 7, 4.4, 10),
        ];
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

    function updateQuantite($userId, $idProduit, $nouvelleQuantite) {
        global $conn;
        include_once __DIR__ . '/../include/connect.inc.php';

        if ($conn instanceof PDO) {
            try {
                if ($nouvelleQuantite > 0) {
                    $req = 'UPDATE LignePanier SET qte = :quantite WHERE IdPanier = (SELECT IdPanier FROM Panier WHERE IdUser = :IdUser) AND IdProduit = :IdProduit;';
                    $res = $conn->prepare($req);
                    $res->execute([':quantite' => $nouvelleQuantite, ':IdUser' => $userId, ':IdProduit' => $idProduit]);
                } else {
                    $req = 'DELETE FROM LignePanier WHERE IdPanier = (SELECT IdPanier FROM Panier WHERE IdUser = :IdUser) AND IdProduit = :IdProduit;';
                    $res = $conn->prepare($req);
                    $res->execute([':IdUser' => $userId, ':IdProduit' => $idProduit]);
                }
                return true;
            }  catch (PDOException $e) {
                error_log('Erreur panier : ' . $e->getMessage());
                return false;
            }
        }
        return true;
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
}