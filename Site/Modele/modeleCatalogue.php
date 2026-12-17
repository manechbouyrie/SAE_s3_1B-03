<?php
include_once __DIR__ . '/../Objet/Items.php';

class modeleCatalogue {
    public function getListItems(){
        global $conn;
        include_once __DIR__ . '/../include/connect.inc.php';
        $ListProduits = [];
        if ($conn instanceof PDO) {
            try {
                $req = 'SELECT * FROM Produit;';
                $res = $conn->prepare($req);
                $res->execute();
                foreach($res as $item){
                    $ListProduits[] = new Produit($item['IdProduit'],$item['nom'],$item['prix'],$item['NomCategorie'],$item['Coloris'],$item['Commentaire'],$item['DteAjout'],
                    $item['Matiere'],$item['NbrAchat'],$item['Note'],$item['Stock']);
                }
            } catch (PDOException $e) {
                return $this->getPlaceholderItems();
            }
        }

        return empty($ListProduits) ? $this->getPlaceholderItems() : $ListProduits;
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

    public function getListItemsTrier(){
        global $conn;
        include_once __DIR__ . '/../include/connect.inc.php';
        $ListProduits = [];
        if ($conn instanceof PDO) {
            try {

                $req = 'SELECT * FROM Produit S AND soldes S';
                if (isset($_GET['recherche'])) {
                    $req .= ' WHERE nom LIKE LOWER(%:recherche%) OR NomCategorie LIKE LOWER(%:recherche%) or Coloris LIKE LOWER(%:recherche%) or Matiere LIKE LOWER(%:recherche%) or Commentaire LIKE LOWER(%:recherche%)';
                }
                if(isset($_GET['prix_min']) && isset($_GET['prix_max'])){
                    $req .= ' WHERE prix BETWEEN :prix_min AND :prix_max';
                }
                if(isset($_GET['nouveaute'])) {
                    $req .= ' ORDER BY DteAjout DESC';
                }
                if(isset($_GET['soldes'])) {
                    $req .= ' WHERE soldes.IdProduit = Produit.IdProduit';
                }
                if (isset($_GET['categorie'])) {
                    $req .= ' WHERE NomCategorie = :categorie';
                }
                if (isset($_GET['orderby'])) {
                    $req .= ' ORDER BY :orderby';
                }
                $res = $conn->prepare($req);
                $res->execute([
                    ':recherche' => $_GET['recherche'] ?? null,
                    ':prix_min' => $_GET['prix_min'] ?? null,
                    ':prix_max' => $_GET['prix_max'] ?? null,
                    ':orderby' => $_GET['orderby'] ?? null,
                ]);
                foreach($res as $item){
                    $ListProduits[] = new Produit($item['IdProduit'],$item['nom'],$item['prix'],$item['NomCategorie'],$item['Coloris'],$item['Commentaire'],$item['DteAjout'],
                    $item['Matiere'],$item['NbrAchat'],$item['Note'],$item['Stock']);
                }
            } catch (PDOException $e) {
                return $this->getPlaceholderItemsTrier();
            }
        }

        return empty($ListProduits) ? $this->getPlaceholderItemsTrier() : $ListProduits;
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
    private function getPlaceholderItemsTrier(){
        return [
            new Produit(2, 'Ruban compétition 6 m', 18.50, 'Competition', 'Rose', 'Ruban léger pour les enchaînements.', '2026-02-02', 'Satin', 11, 4.6, 8),
            new Produit(3, 'Corde de gymnastique', 12.90, 'Initiation', 'Jaune', 'Corde facile à ajuster pour l’entraînement.', '2026-02-12', 'Nylon', 24, 4.5, 15),
            new Produit(4, 'Massues de gymnastique', 29.90, 'Collection', 'Violet', 'Paire de massues équilibrées et résistantes.', '2026-03-01', 'Plastique', 9, 4.7, 6),
            new Produit(5, 'Housse de transport', 14.90, 'Accessoires', 'Noir', 'Housse pratique pour transporter vos accessoires.', '2026-03-10', 'Polyester', 7, 4.4, 10),
        ];
    
    }

}
?>