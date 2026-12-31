<?php

class modeleHistorique {

    // Commandes du client (sans les devis), la plus récente en premier. null en cas de panne.
    function getCommandes($userId) {
        global $conn;
        include_once __DIR__ . '/../include/connect.inc.php';

        if (!($conn instanceof PDO)) {
            return null;
        }
        try {
            $req = "SELECT C.numeroCommande, C.DateCommande, C.Etat, C.AdrLivraison, L.qte, L.prixUnitaire, P.nom
                    FROM Commande C, LigneCommande L, Produit P
                    WHERE L.numeroCommande = C.numeroCommande AND P.IdProduit = L.IdProduit
                    AND C.IdUser = :IdUser AND C.Etat <> 'DEVIS'
                    ORDER BY C.DateCommande DESC, C.numeroCommande DESC, P.nom;";
            $res = $conn->prepare($req);
            $res->execute([':IdUser' => $userId]);

            // Une ligne SQL par produit : on les regroupe par commande
            $commandes = [];
            foreach ($res->fetchAll(PDO::FETCH_ASSOC) as $ligne) {
                $numero = $ligne['numeroCommande'];
                if (!isset($commandes[$numero])) {
                    $commandes[$numero] = [
                        'date'    => $ligne['DateCommande'],
                        'etat'    => $ligne['Etat'],
                        'adresse' => $ligne['AdrLivraison'],
                        'total'   => 0.0,
                        'lignes'  => [],
                    ];
                }
                $commandes[$numero]['lignes'][] = $ligne;
                // Le prix est celui payé à la commande, pas le prix actuel du produit
                $commandes[$numero]['total'] += $ligne['qte'] * $ligne['prixUnitaire'];
            }
            return $commandes;
        } catch (PDOException $e) {
            error_log('Erreur historique : ' . $e->getMessage());
            return null;
        }
    }
}
?>
