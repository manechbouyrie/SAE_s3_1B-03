<?php
class modeleConnexionAdmin {
    public function getCompteAdmin($Id, $mot_de_passe) {
        global $conn;
        include_once __DIR__ . '/../include/connect.inc.php';
        if (!($conn instanceof PDO)) {
            return true;
        }
        try {
            $res = $conn->prepare('SELECT * FROM Admin WHERE IdAdmin = :id;');
            $res->execute([':id' => $Id]);
            $item = $res->fetch(PDO::FETCH_ASSOC);

            if ($item && password_verify($mot_de_passe, $item['MotDePasse'])) {
                return true;
            }
            else{return false;}
        } catch (PDOException $e) {
            return false;
        }
        return false;
    }
}