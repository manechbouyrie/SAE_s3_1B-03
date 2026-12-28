<?php 

class modeleCommande {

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
}
?>
