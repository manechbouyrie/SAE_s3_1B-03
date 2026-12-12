<?php
class modeleModePaiement {
    public function getCarteById($idCompte){
        global $conn;
        include_once __DIR__ . '/../include/connect.inc.php';
        if ($conn instanceof PDO) {
            try {
                $req = 'SELECT * FROM Carte WHERE IdCompte = :idCompte;';
                $res = $conn->prepare($req);
                $res->execute([':idCompte' => $idCompte]);
                $item = $res->fetch(PDO::FETCH_ASSOC);
                if ($item) {
                    return new Carte($item['IdAdresse'] ?? 0, $item['Adresse'] ?? 'Adresse inconnue', $item['CodePostal'] ?? '00000', $item['Ville'] ?? 'Ville inconnue', $item['Pays'] ?? 'Pays inconnu');
                }
            } catch (PDOException $e) {
                return new Adresse(0, '', '', '', '');
            }
        }
        return new Adresse(0, '', '', '', '');
    }

    public function creerCommande(
        int $idUser,
        string $adrLivraison,
        string $adrFacturation,
        string $contact,
        Panier $panier,
        ) {
        $etat = 'Payée';
        global $conn;
        include_once __DIR__ . '/../include/connect.inc.php';

        if (empty($panier)) {
            return null;
        }
        if (!($conn instanceof PDO)) {
            return "0";
        }

        try {

            // 1. Insertion dans la table Commande
            $req = "INSERT INTO Commande (IdUser, DateCommande, Etat, AdrLivraison, AdrFacturation, Contact)
                            VALUES (:idUser, NOW(), :etat, :adrLivraison, :adrFacturation, :contact)";

            $res = $conn->prepare($req);
            $res->execute([
                ':idUser'         => $idUser,
                ':etat'           => $etat,
                ':adrLivraison'   => $adrLivraison,
                ':adrFacturation' => $adrFacturation,
                ':contact'        => $contact,
            ]);

            // Récupération du numeroCommande auto-incrémenté
            $numeroCommande = $conn>lastInsertId();

            // 2. Insertion de chaque produit dans LigneCommande
            $req = "INSERT INTO LigneCommande (numeroCommande, IdProduit, qte, prixUnitaire)
                         VALUES (:numeroCommande, :idProduit, :qte, :prixUnitaire)";
            $res = $conn->prepare($sqlLigne);

            $articles  = $panier->getArticles();   // [idProduit => Produit]
$quantites = $panier->getQuantites();  // [idProduit => int]

foreach ($articles as $idProduit => $produit) {
    $qte = (int) ($quantites[$idProduit] ?? 0);
    if ($qte <= 0) {
        continue;
    }

    // Adaptez getPrix() / getPrixUnitaire() selon le nom exact du getter dans votre classe Produit
    $prixUnitaire = (float) $produit->getPrix();

    $res>execute([
        ':numeroCommande' => $numeroCommande,
        ':idProduit'      => (int) $idProduit, // ou (int) $produit->getId()
        ':qte'            => $qte,
        ':prixUnitaire'   => $prixUnitaire,
    ]);
}

            $conn->commit();
            return $numeroCommande;
        } catch (PDOException $e) {
            if ($conn->inTransaction()) {
                $conn->rollBack();
            }
            return null;
        }
    }
}