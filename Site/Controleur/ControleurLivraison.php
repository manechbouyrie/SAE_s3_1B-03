<?php
require_once __DIR__ . '/../Modele/modeleLivraison.php';

class ControleurLivraison {
    private $modeleLivraison;

    public function __construct() {
        $this->modeleLivraison = new modeleLivraison();
    }

    public function read(): void {

        $nomComplet = $_SESSION['user']->getNom() . ' ' . $_SESSION['user']->getPrenom() ?? '';
        $adresse = $_SESSION['adresse']->getAdresse() ?? '';
        $ville = $_SESSION['adresse']->getVille() ?? '';
        $codePostal = $_SESSION['adresse']->getCodePostal() ?? '';
        $pays = $_SESSION['adresse']->getPays() ?? '';
        

        include __DIR__ . '/../include/head.php';
        include __DIR__ . '/../include/header.php';
        include __DIR__ . '/../Vue/VueLivraison.php';
        include __DIR__ . '/../include/footer.php';
    }
}
?>