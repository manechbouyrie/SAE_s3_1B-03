<?php

class ControleurModePaiment {

    public function read(): void {
        
        if (!isset($_SESSION['adresseLivraison']) || $_SESSION['adresseLivraison'] == '' || !isset($_SESSION['commande_validee']) || $_SESSION['commande_validee'] != 'true')
            {
            header('Location: index.php?route=home');
            exit;
        }
        $panier = $_SESSION['commande'];
        $articles = $panier->getArticles();
        $adresseLivraison = $_SESSION['adresseLivraison'];
        $adresseLivraisonNom = $_SESSION['adresseLivraisonNom'];
        $adresseFacturation = $_SESSION['adresseLivraison'];
        $adresseFacturationNom = $_SESSION['adresseFacturationNom'];

        include __DIR__ . '/../include/head.php';
        include __DIR__ . '/../include/header.php';
        include __DIR__ . '/../Vue/VueModePaiment.php';
        include __DIR__ . '/../include/footer.php';
    }

    
}
?>