<?php
require_once __DIR__ . '/../Modele/modelePanier.php';
require_once __DIR__ . '/../Objet/Panier.php';

class ControleurPanier {
    private modelePanier $modelePanier;

    public function __construct() {
        $this->modelePanier = new modelePanier();
    }

    public function read(): void {

        $panier = $this->modelePanier->getArticles($_SESSION['user']->getId());
        $message = null;
        $totalGeneral = 0.0;
        $articles = $panier->getArticles();
        
        include __DIR__ . '/../include/head.php';
        include __DIR__ . '/../include/header.php';
        include __DIR__ . '/../Vue/VuePanier.php';
        include __DIR__ . '/../include/footer.php';
    }
}
?>