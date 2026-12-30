<?php
class modeleCompte {
    // Renvoie le compte à jour, ou null si rien n'a pu être enregistré
    public function modifCompte($userId, $nom, $prenom, $email, $numeroTelephone) {
        global $conn;
        include_once __DIR__ . '/../include/connect.inc.php';
        if (!($conn instanceof PDO)) { return null; }
        try {
            $res = $conn->prepare('UPDATE `User` SET nom = :nom, prenom = :prenom, mail = :email, num = :num WHERE IdUser = :id;');
            $res->execute([':nom' => $nom, ':prenom' => $prenom, ':email' => $email, ':num' => $numeroTelephone, ':id' => $userId]);
            return new Compte($userId, $nom, $prenom, $email, $numeroTelephone, $_SESSION['user']->getPtsFidelite());
        } catch (PDOException $e) {
            error_log('Erreur modification compte : ' . $e->getMessage());
            return null;
        }
    }

    public function modifMdp($userId, $mot_de_passe) {
        global $conn;
        include_once __DIR__ . '/../include/connect.inc.php';
        if (!($conn instanceof PDO)) { return false; }
        try {
            $res = $conn->prepare('UPDATE `User` SET mdp = :mdp WHERE IdUser = :id;');
            $res->execute([':mdp' => password_hash($mot_de_passe, PASSWORD_DEFAULT), ':id' => $userId]);
            return true;
        } catch (PDOException $e) {
            error_log('Erreur modification mot de passe : ' . $e->getMessage());
            return false;
        }
    }

    // Modifie la première adresse du client, ou la crée s'il n'en a pas
    public function modifAdresse($userId, $adresse, $codePostal, $ville, $pays) {
        global $conn;
        include_once __DIR__ . '/../include/connect.inc.php';
        if (!($conn instanceof PDO)) { return false; }
        try {
            $res = $conn->prepare('SELECT IdAdresse FROM Adresse WHERE IdUser = :id ORDER BY IdAdresse LIMIT 1;');
            $res->execute([':id' => $userId]);
            $idAdresse = $res->fetchColumn();

            $params = [':rue' => $adresse, ':codePostal' => $codePostal, ':ville' => $ville, ':pays' => $pays];
            if ($idAdresse === false) {
                $req = "INSERT INTO Adresse (IdUser, libelle, rue, codePostal, ville, pays) VALUES (:id, 'Domicile', :rue, :codePostal, :ville, :pays);";
                $params[':id'] = $userId;
            } else {
                $req = 'UPDATE Adresse SET rue = :rue, codePostal = :codePostal, ville = :ville, pays = :pays WHERE IdAdresse = :id;';
                $params[':id'] = $idAdresse;
            }
            $conn->prepare($req)->execute($params);
            return true;
        } catch (PDOException $e) {
            error_log('Erreur modification adresse : ' . $e->getMessage());
            return false;
        }
    }

    // Renvoie 'ok', 'commandes' (compte conservé car il a des commandes) ou 'erreur'
    public function supprimerCompte($userId) {
        global $conn;
        include_once __DIR__ . '/../include/connect.inc.php';
        if (!($conn instanceof PDO)) { return 'erreur'; }
        try {
            $conn->beginTransaction();

            // Verrouille le client : aucune commande ne peut être créée pendant la vérification
            $res = $conn->prepare('SELECT IdUser FROM `User` WHERE IdUser = :id FOR UPDATE;');
            $res->execute([':id' => $userId]);

            $res = $conn->prepare("SELECT COUNT(*) FROM Commande WHERE IdUser = :id AND Etat NOT IN ('LIVRE', 'FINI');");
            $res->execute([':id' => $userId]);
            if ($res->fetchColumn() > 0) {
                $conn->rollBack();
                return 'commandes';
            }

            // Panier, adresses et carte partent en cascade ; les commandes terminées restent, sans client
            $res = $conn->prepare('DELETE FROM `User` WHERE IdUser = :id;');
            $res->execute([':id' => $userId]);
            $conn->commit();
            return 'ok';
        } catch (PDOException $e) {
            if ($conn->inTransaction()) {
                $conn->rollBack();
            }
            // 23000 : la clé étrangère des commandes bloque la suppression
            if ($e->getCode() === '23000') { return 'commandes'; }
            error_log('Erreur suppression compte : ' . $e->getMessage());
            return 'erreur';
        }
    }

    public function getAdresseByCompteId($idCompte) {
        global $conn;
        include_once __DIR__ . '/../include/connect.inc.php';
        if ($conn instanceof PDO) {
            try {
                $res = $conn->prepare('SELECT rue, codePostal, ville, pays FROM Adresse WHERE IdUser = :id ORDER BY IdAdresse LIMIT 1;');
                $res->execute([':id' => $idCompte]);
                $item = $res->fetch(PDO::FETCH_ASSOC);
                if ($item) {
                    return new Adresse($item['rue'], $item['codePostal'], $item['ville'], $item['pays']);
                }
            } catch (PDOException $e) {
                error_log('Erreur lecture adresse : ' . $e->getMessage());
            }
        }
        return new Adresse('', '', '', '');
    }
}
?>
