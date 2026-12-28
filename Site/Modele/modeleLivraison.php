<?php
class modeleLivraison {
    public function getAdresseByCompteId($idCompte) {
        global $conn;
        include_once __DIR__ . '/../include/connect.inc.php';
        if ($conn instanceof PDO) {
            try {
                $req = 'SELECT rue, codePostal, ville, pays FROM Adresse WHERE IdUser = :idCompte ORDER BY IdAdresse LIMIT 1;';
                $res = $conn->prepare($req);
                $res->execute([':idCompte' => $idCompte]);
                $item = $res->fetch(PDO::FETCH_ASSOC);
                if ($item) {
                    return new Adresse($item['rue'], $item['codePostal'], $item['ville'], $item['pays']);
                }
            } catch (PDOException $e) {
                return new Adresse('', '', '', '');
            }
        }
        return new Adresse('', '', '', '');
    }
}
?>