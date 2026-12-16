<?php
class modeleModePaiement {
    public string $erreur = '';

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
                    return new Carte($item['Adresse'] ?? 'Adresse inconnue', $item['CodePostal'] ?? '00000', $item['Ville'] ?? 'Ville inconnue', $item['Pays'] ?? 'Pays inconnu');
                }
            } catch (PDOException $e) {
                return new Adresse('', '', '', '');
            }
        }
        return new Adresse('', '', '', '');
    }

    public function creerCommande(int $idUser, string $adrLivraison, string $adrFacturation,
                              string $contact, Panier $panier, string $modePaiement) {
        global $conn;
        include_once __DIR__ . '/../include/connect.inc.php';
        $this->erreur = '';

        if ($panier->isEmpty() || !($conn instanceof PDO)) {
            return null;
        }
        $numeroCommande = 0;

        try {
            // 1. La commande est créée en DEVIS
            $req = "INSERT INTO Commande (IdUser, Etat, AdrLivraison, AdrFacturation, Contact)
                    VALUES (:idUser, 'DEVIS', :adrLivraison, :adrFacturation, :contact)";
            $conn->prepare($req)->execute([
                ':idUser'         => $idUser,
                ':adrLivraison'   => $adrLivraison,
                ':adrFacturation' => $adrFacturation,
                ':contact'        => $contact !== '' ? $contact : 'Non renseigné',
            ]);
            $numeroCommande = (int) $conn->lastInsertId();

            // 2. Une ligne de commande par produit du panier
            $res = $conn->prepare("INSERT INTO LigneCommande (numeroCommande, IdProduit, qte, prixUnitaire)
                                VALUES (:numeroCommande, :idProduit, :qte, :prixUnitaire)");
            $quantites = $panier->getQuantites();
            foreach ($panier->getArticles() as $idProduit => $produit) {
                $res->execute([
                    ':numeroCommande' => $numeroCommande,
                    ':idProduit'      => (int) $idProduit,
                    ':qte'            => (int) ($quantites[$idProduit] ?? 1),
                    ':prixUnitaire'   => (float) $produit->getPrix(),
                ]);
            }

            // 3. La base valide la commande (stock, impayés) : procédure stockée
            $conn->prepare('CALL sp_valider_commande(:num)')->execute([':num' => $numeroCommande]);

            // 4. La base enregistre le paiement : procédure stockée
            $conn->prepare('CALL sp_payer_commande(:num, :mode)')
                ->execute([':num' => $numeroCommande, ':mode' => $modePaiement]);

            // 5. On vide le panier de l'utilisateur
            $conn->prepare('DELETE FROM LignePanier WHERE IdPanier = (SELECT IdPanier FROM Panier WHERE IdUser = :u)')
                ->execute([':u' => $idUser]);

            return $numeroCommande;
        } catch (PDOException $e) {
            // Erreur voulue par la base (SIGNAL) : on garde son message
            $this->erreur = ($e->getCode() === '45000') ? ($e->errorInfo[2] ?? '') : '';
            error_log('Erreur commande : ' . $e->getMessage());

            // On supprime le devis qui n'a pas pu être validé
            if ($numeroCommande > 0) {
                $conn->prepare('DELETE FROM LigneCommande WHERE numeroCommande = :n')->execute([':n' => $numeroCommande]);
                $conn->prepare("DELETE FROM Commande WHERE numeroCommande = :n AND Etat = 'DEVIS'")->execute([':n' => $numeroCommande]);
            }
            return null;
        }
    }
}