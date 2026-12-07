<?php 

class modelePanier {
    function getArticles($userId) {
        global $conn;
        include_once __DIR__ . '/../include/connect.inc.php';

        $panier = new Panier();
        if ($conn instanceof PDO) {
            try {
                $req = 'SELECT PR.*, L.quantite FROM Produit PR, Panier P, LignePanier L WHERE PR.IdProduit = L.IdProduit AND P.IdPanier = L.IdPanier AND P.IdUser = :IdUser;';
                $res = $conn->prepare($req);
                $res->execute([':IdUser' => $userId]);
                $res = $res->fetchAll(PDO::FETCH_ASSOC);
                $panier = new Panier();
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
                    $panier->ajouterArticle($produit, (int) $item['quantite']);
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

    function updateQuantite($userId, $idProduit, $nouvelleQuantite) {
        global $conn;
        include_once __DIR__ . '/../include/connect.inc.php';

        if ($conn instanceof PDO) {
            try {
                if ($nouvelleQuantite > 0) {
                    $req = 'UPDATE LignePanier SET quantite = :quantite WHERE IdPanier = (SELECT IdPanier FROM Panier WHERE IdUser = :IdUser) AND IdProduit = :IdProduit;';
                    $res = $conn->prepare($req);
                    $res->execute([':quantite' => $nouvelleQuantite, ':IdUser' => $userId, ':IdProduit' => $idProduit]);
                } else {
                    $req = 'DELETE FROM LignePanier WHERE IdPanier = (SELECT IdPanier FROM Panier WHERE IdUser = :IdUser) AND IdProduit = :IdProduit;';
                    $res = $conn->prepare($req);
                    $res->execute([':IdUser' => $userId, ':IdProduit' => $idProduit]);
                }
                return true;
            } catch (PDOException $e) {
                return true;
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
                return true;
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
                return true;
            }
        }
        return true;
    }
}