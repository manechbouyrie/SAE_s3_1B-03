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
                return null;
            }
        }

        return empty($ListProduits) ? null : $ListProduits;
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

    public function getSuggestions($query) {
        $suggestions = [];
        foreach ($this->searchProductRows($query, 6) as $item) {
            $suggestions[] = [
                'id' => (int) $item['IdProduit'],
                'name' => $item['nom'],
                'category' => $item['NomCategorie'],
                'price' => (float) $item['prix'],
            ];
        }
        return $suggestions;
    }

    public function getListItemsRecherche($query) {
        $ListProduits = [];
        foreach ($this->searchProductRows($query) as $item) {
            $ListProduits[] = new Produit(
                $item['IdProduit'], $item['nom'], $item['prix'], $item['NomCategorie'],
                $item['Coloris'], $item['Commentaire'], $item['DteAjout'], $item['Matiere'],
                $item['NbrAchat'], $item['Note'], $item['Stock']
            );
        }
        return $ListProduits;
    }

    private function searchProductRows($query, $limit = null) {
        global $conn;
        include_once __DIR__ . '/../include/connect.inc.php';

        $query = trim((string) $query);
        if ($query === '' || !($conn instanceof PDO)) {
            return [];
        }

        $escapedQuery = strtr($query, ['!' => '!!', '%' => '!%', '_' => '!_']);
        $likeContains = '%' . $escapedQuery . '%';
        $likePrefix = $escapedQuery . '%';
        $limitClause = $limit === null ? '' : ' LIMIT ' . max(1, (int) $limit);
        $sql = 'SELECT IdProduit, nom, prix, NomCategorie, Coloris, Commentaire, DteAjout, Matiere, NbrAchat, Note, Stock
                FROM Produit
                WHERE nom LIKE :nom_contient ESCAPE \'!\'
                   OR NomCategorie LIKE :categorie_contient ESCAPE \'!\'
                   OR Coloris LIKE :coloris_contient ESCAPE \'!\'
                   OR Matiere LIKE :matiere_contient ESCAPE \'!\'
                   OR Commentaire LIKE :commentaire_contient ESCAPE \'!\'
                ORDER BY CASE
                    WHEN LOWER(nom) = LOWER(:nom_exact) THEN 0
                    WHEN nom LIKE :nom_debut ESCAPE \'!\' THEN 1
                    WHEN NomCategorie LIKE :categorie_debut ESCAPE \'!\' THEN 2
                    WHEN Coloris LIKE :coloris_debut ESCAPE \'!\' THEN 3
                    ELSE 4
                END, nom ASC' . $limitClause;

        try {
            $statement = $conn->prepare($sql);
            $statement->execute([
                ':nom_contient' => $likeContains,
                ':categorie_contient' => $likeContains,
                ':coloris_contient' => $likeContains,
                ':matiere_contient' => $likeContains,
                ':commentaire_contient' => $likeContains,
                ':nom_exact' => $query,
                ':nom_debut' => $likePrefix,
                ':categorie_debut' => $likePrefix,
                ':coloris_debut' => $likePrefix,
            ]);
            return $statement->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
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
                return null;
            }
        }

        return empty($ListProduits) ? null : $ListProduits;
    }


}
?>