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

    public function getListItemsTrier(){
        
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
}