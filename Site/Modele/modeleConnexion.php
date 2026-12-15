<?php
class modeleConnexion {
    
    public function getCompteByEmail($email, $mot_de_passe) {
        global $conn;
        include_once __DIR__ . '/../include/connect.inc.php';
        if (!($conn instanceof PDO)) {
            return null;
        }
        try {
            $res = $conn->prepare('SELECT * FROM `User` WHERE mail = :email;');
            $res->execute([':email' => $email]);
            $item = $res->fetch(PDO::FETCH_ASSOC);

            if ($item && password_verify($mot_de_passe, $item['mdp'])) {
                return new Compte($item['IdUser'], $item['nom'], $item['prenom'], $item['mail'], $item['num'], $item['PtsFidelite']);
            }
            return null;
        } catch (PDOException $e) {
            error_log('Erreur connexion : ' . $e->getMessage());
            return null;
        }
    }

    public function addCompte($nom, $prenom, $email, $numeroTelephone, $mot_de_passe) {
        global $conn;
        include_once __DIR__ . '/../include/connect.inc.php';
        if (!($conn instanceof PDO)) {
            return false;
        }
        try {
            $req = 'INSERT INTO `User` (nom, prenom, mail, num, mdp) VALUES (:nom, :prenom, :email, :num, :mdp);';
            $res = $conn->prepare($req);
            $res->execute([
                ':nom' => $nom,
                ':prenom' => $prenom,
                ':email' => $email,
                ':num' => $numeroTelephone,
                ':mdp' => password_hash($mot_de_passe, PASSWORD_DEFAULT)
            ]);
            return (int) $conn->lastInsertId();
        } catch (PDOException $e) {
            error_log('Erreur inscription : ' . $e->getMessage());
            return false;
        }
    }

    public function addAdresse($idUser, $rue, $ville, $codePostal, $pays) {
        global $conn;
        include_once __DIR__ . '/../include/connect.inc.php';
        if (!($conn instanceof PDO)) {
            return false;
        }
        try {
            $req = 'INSERT INTO Adresse (IdUser, libelle, rue, codePostal, ville, pays) VALUES (:idUser, :libelle, :rue, :codePostal, :ville, :pays);';
            $res = $conn->prepare($req);
            $res->execute([
                ':idUser' => $idUser,
                ':libelle' => 'Domicile',
                ':rue' => $rue,
                ':codePostal' => $codePostal,
                ':ville' => $ville,
                ':pays' => $pays !== '' ? $pays : 'France'
            ]);
            return true;
        } catch (PDOException $e) {
            error_log('Erreur adresse : ' . $e->getMessage());
            return false;
        }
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
                    return new Adresse($item['Adresse'] ?? 'Adresse inconnue', $item['CodePostal'] ?? '00000', $item['Ville'] ?? 'Ville inconnue', $item['Pays'] ?? 'Pays inconnu');
                }
            } catch (PDOException $e) {
                return new Adresse('', '', '', '');
            }
        }
        return new Adresse('', '', '', '');
    }
}