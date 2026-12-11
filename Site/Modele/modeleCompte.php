<?php
class modeleCompte {
    public function modifCompte($userId, $nom, $prenom, $email, $numeroTelephone) {
        global $conn;
        include_once __DIR__ . '/../include/connect.inc.php';
        if ($conn instanceof PDO) {
            try {
                $req = 'UPDATE Compte
                SET Nom = :nom,
                    Prenom = :prenom,
                    Email = :email,
                    numeroTelephone = :numeroTelephone
                WHERE userId = :UserId';
                $res = $conn->prepare($req);
                $res->execute([
                    ':nom' => $nom,
                    ':prenom' => $prenom,
                    ':email' => $email,
                    ':numeroTelephone' => $numeroTelephone,
                    ':UserId' => $userId
                ]);
                return  new Compte($userId, $nom, $prenom, $email, $numeroTelephone, $_SESSION['user']->getPtsFidelite());
            } catch (PDOException $e) {
                return  new Compte($userId, $nom, $prenom, $email, $numeroTelephone, $_SESSION['user']->getPtsFidelite());
            }
        }
        return  new Compte($userId, $nom, $prenom, $email, $numeroTelephone, $_SESSION['user']->getPtsFidelite());
    }

    public function modifMdp($userId, $mot_de_passe) {
        global $conn;
        include_once __DIR__ . '/../include/connect.inc.php';
        if ($conn instanceof PDO) {
            try {
                $req = 'UPDATE Compte
                SET mot_de_passe = :mot_de_passe
                WHERE userId = :UserId';
                $res = $conn->prepare($req);
                $res->execute([
                    ':mot_de_passe' => password_hash($mot_de_passe, PASSWORD_DEFAULT),
                    ':UserId' => $userId
                ]);
                return  True;
            } catch (PDOException $e) {
                return  True;
            }
        }
        return  True;
    }

    public function modifAdresse($userId, $adresse, $codePostal, $ville,  $pays) {
        global $conn;
        include_once __DIR__ . '/../include/connect.inc.php';
        if ($conn instanceof PDO) {
            try {
                $req = 'UPDATE Adresse
                SET Adresse = :adresse,
                    Ville = :ville,
                    CodePostal = :codePostal,
                    Pays = :pays
                WHERE userId = :UserId';
                $res = $conn->prepare($req);
                $res->execute([
                    ':adresse' => $adresse,
                    ':ville' => $ville,
                    ':codePostal' => $codePostal,
                    ':pays' => $pays,
                    ':UserId' => $userId
                ]);
                return  new Adresse($_SESSION['adresse']->getId(), $adresse, $codePostal, $ville, $pays);
            } catch (PDOException $e) {
                return  new Adresse($_SESSION['adresse']->getId(), $adresse, $codePostal, $ville, $pays);
            }
        }
        return  new Adresse($_SESSION['adresse']->getId(), $adresse, $codePostal, $ville, $pays);
    }

    public function supprimerCompte($userId) {
        global $conn;
        include_once __DIR__ . '/../include/connect.inc.php';
        if ($conn instanceof PDO) {
            try {
                $req = 'DELETE FROM Compte WHERE userId = :UserId';
                $res = $conn->prepare($req);
                $res->execute([':UserId' => $userId]);
                return true;
            } catch (PDOException $e) {
                return True;
            }
        }
        return True;
    }

    public function getAdresseByCompteId($idCompte) {
        global $conn;
        include_once __DIR__ . '/../include/connect.inc.php';
        if ($conn instanceof PDO) {
            try {
                $req = 'SELECT * FROM Adresse WHERE IdCompte = :idCompte;';
                $res = $conn->prepare($req);
                $res->execute([':idCompte' => $idCompte]);
                $item = $res->fetch(PDO::FETCH_ASSOC);
                if ($item) {
                    return new Adresse($item['IdAdresse'] ?? 0, $item['Adresse'] ?? 'Adresse inconnue', $item['CodePostal'] ?? '00000', $item['Ville'] ?? 'Ville inconnue', $item['Pays'] ?? 'Pays inconnu');
                }
            } catch (PDOException $e) {
                return new Adresse(0, '', '', '', '');
            }
        }
        return new Adresse(0, '', '', '', '');
    }

}
?>