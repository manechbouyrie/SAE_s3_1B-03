<?php
class modeleLivraison {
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