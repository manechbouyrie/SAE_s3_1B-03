<?php
include_once __DIR__ . '/../Objet/Compte.php';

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
        return null;
    }
}