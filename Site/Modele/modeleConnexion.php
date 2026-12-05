<?php
class modeleConnexion {
    
    public function getCompteByEmail($email, $mot_de_passe) {
        global $conn;
        include_once __DIR__ . '/../include/connect.inc.php';
        if ($conn instanceof PDO) {
            try {
                $req = 'SELECT * FROM Compte WHERE Email = :email and MotDePasse = :mot_de_passe;';
                $res = $conn->prepare($req);
                $res->execute([':email' => $email, ':mot_de_passe' => $mot_de_passe]);
                $item = $res->fetch(PDO::FETCH_ASSOC);
                if ($item) {
                    return new Compte($item['IdCompte'], $item['Nom'], $item['Prenom'], $item['Email'], $item['numeroTelephone'], $item['PtsFidelite']);
                }
            } catch (PDOException $e) {
                return new Compte(0, 'Test', 'test', 'test.test@exemple.com', '0000000000', 0);
            }
        }
        return new Compte(0, 'Test', 'test', 'test.test@exemple.com', '0000000000', 0);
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
                return new Adresse(0, 'Adresse inconnue', '00000', 'Ville inconnue', 'Pays inconnu');
            }
        }
        return new Adresse(0, 'Adresse inconnue', '00000', 'Ville inconnue', 'Pays inconnu');
    }
}