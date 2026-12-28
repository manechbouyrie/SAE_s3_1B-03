<?php
include_once __DIR__ . '/../Objet/Items.php';

class modeleCatalogue {

    private const CATEGORIES = [
        'initiation'  => ['Initiation'],
        'collection'  => ['Collection'],
        'competition' => ['Haute performance', 'Toupies modulables'],
        'accessoires' => ['Arènes', 'Lanceurs', 'Rangement', 'Entretien', 'Pièces de réparation', "Pièces d'amélioration"],
    ];

    private const REGROUPEMENTS = [
        'nouveaute' => 'Nouveautés',
        'soldes'    => 'Soldes',
    ];

    private const TRIS = [
        'popularite' => 'NbrAchat DESC, IdProduit',
        'prix_asc'   => 'prix ASC, IdProduit',
        'prix_desc'  => 'prix DESC, IdProduit',
        'note_desc'  => 'Note DESC, IdProduit',
        'nouveaute'  => 'DteAjout DESC, IdProduit',
    ];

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

    public function getListItemsTrier(array $filtres){
        global $conn;
        include_once __DIR__ . '/../include/connect.inc.php';
        if (!($conn instanceof PDO)) {
            return null;
        }
        $filtres = array_filter($filtres, 'is_string');
        $req = 'SELECT * FROM Produit WHERE 1=1';
        $params = [];

        if (!empty($filtres['recherche'])) {
            $req .= ' AND (nom LIKE ? OR NomCategorie LIKE ? OR Coloris LIKE ? OR Matiere LIKE ? OR Commentaire LIKE ?)';
            $motif = '%' . addcslashes(trim($filtres['recherche']), '%_\\') . '%';
            array_push($params, $motif, $motif, $motif, $motif, $motif);
        }
        if (isset($filtres['prix_min'], $filtres['prix_max'])) {
            $req .= ' AND prix BETWEEN ? AND ?';
            array_push($params, $filtres['prix_min'], $filtres['prix_max']);
        }
        if (!empty($filtres['categorie'])) {
            $parents = self::CATEGORIES[$filtres['categorie']] ?? [$filtres['categorie']];
            $marqueurs = implode(',', array_fill(0, count($parents), '?'));
            $req .= " AND NomCategorie IN (SELECT NomCategorie FROM Categorie WHERE ParentCategorie IN ($marqueurs))";
            array_push($params, ...$parents);
        }
        foreach (self::REGROUPEMENTS as $cle => $libelle) {
            if (isset($filtres[$cle])) {
                $req .= ' AND IdProduit IN (SELECT IdProduit FROM ProduitRegroupement JOIN Regroupement USING (IdRegroupement) WHERE libelle = ?)';
                $params[] = $libelle;
            }
        }
        $req .= ' ORDER BY ' . (self::TRIS[$filtres['orderby'] ?? ''] ?? self::TRIS['popularite']);

        try {
            $res = $conn->prepare($req);
            $res->execute($params);
            $ListProduits = [];
            foreach ($res as $item) {
                $ListProduits[] = new Produit($item['IdProduit'], $item['nom'], $item['prix'], $item['NomCategorie'], $item['Coloris'], $item['Commentaire'], $item['DteAjout'],
                    $item['Matiere'], $item['NbrAchat'], $item['Note'], $item['Stock']);
            }
            return $ListProduits;
        } catch (PDOException $e) {
            error_log('Erreur catalogue : ' . $e->getMessage());
            return null;
        }
    }
}
?>