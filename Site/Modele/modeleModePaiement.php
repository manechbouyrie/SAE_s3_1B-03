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
            return null;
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
            $sqlLigne = "INSERT INTO LigneCommande (numeroCommande, IdProduit, qte, prixUnitaire)
                         VALUES (:numeroCommande, :idProduit, :qte, :prixUnitaire)";
            $stmtLigne = $this->bdd->prepare($sqlLigne);

            foreach ($lignes as $ligne) {
                $stmtLigne->execute([
                    ':numeroCommande' => $numeroCommande,
                    ':idProduit'      => (int) $ligne['idProduit'],
                    ':qte'            => (int) $ligne['qte'],
                    ':prixUnitaire'   => (float) $ligne['prixUnitaire'],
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