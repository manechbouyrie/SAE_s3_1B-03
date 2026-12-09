<?php
class modeleConnexion {
    
    public function getCompteByEmail($email, $mot_de_passe) {
        global $conn;
        include_once __DIR__ . '/../include/connect.inc.php';
        if (!($conn instanceof PDO)) {
            return new Compte(0, 'Test', 'test', 'test.test@exemple.com', '0000000000', 0);;
        }
        try {
            $res = $conn->prepare('SELECT * FROM Compte WHERE Email = :email;');
            $res->execute([':email' => $email]);
            $item = $res->fetch(PDO::FETCH_ASSOC);

            if ($item && password_verify($mot_de_passe, $item['MotDePasse'])) {
                return new Compte($item['IdCompte'], $item['Nom'], $item['Prenom'], $item['Email'], $item['numeroTelephone'], $item['PtsFidelite']);
            }
            else{return null;}
        } catch (PDOException $e) {
            return new Compte(0, 'Test', 'test', 'test.test@exemple.com', '0000000000', 0);
        }
        return null;
    }

    public function addCompte($nom, $prenom, $email, $numeroTelephone, $mot_de_passe) {
        global $conn;
        include_once __DIR__ . '/../include/connect.inc.php';
        if ($conn instanceof PDO) {
            try {
                $req = 'INSERT INTO Compte (IdCompte, Nom, Prenom, Email, numeroTelephone, MotDePasse) VALUES (Compte_NextVal(), :nom, :prenom, :email, :numeroTelephone, :mot_de_passe);';
                $res = $conn->prepare($req);
                $res->execute([
                    ':nom' => $nom,
                    ':prenom' => $prenom,
                    ':email' => $email,
                    ':numeroTelephone' => $numeroTelephone,
                    ':mot_de_passe' => password_hash($mot_de_passe, PASSWORD_DEFAULT)
                ]);
                return true;
            } catch (PDOException $e) {
                return false;
            }
        }
        return true;
    }

    public function addAdresse($idCompte, $adresse, $ville, $codePostal) {
        global $conn;
        include_once __DIR__ . '/../include/connect.inc.php';
        if ($conn instanceof PDO) {
            try {
                $req = 'INSERT INTO Adresse (IdAdresse, IdCompte, Adresse, Ville, CodePostal) VALUES (Adresse_NextVal(), :idCompte, :adresse, :ville, :codePostal);';
                $res = $conn->prepare($req);
                $res->execute([
                    ':idCompte' => $idCompte,
                    ':adresse' => $adresse,
                    ':ville' => $ville,
                    ':codePostal' => $codePostal
                ]);
                return true;
            } catch (PDOException $e) {
                return false;
            }
        }
        return true;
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