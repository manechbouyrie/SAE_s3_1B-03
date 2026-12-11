<?php

class ControleurModePaiment {

    public function __construct() {
        $this->modeleModePaiement = new modeleModePaiement();
    }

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
    
    public function do_Paiment(): void{
        if (!isset($_SESSION['adresseLivraison']) || $_SESSION['adresseLivraison'] == '' || !isset($_SESSION['commande_validee']) || $_SESSION['commande_validee'] != 'true')
            {
            header('Location: index.php?route=home');
            exit;
        }
        if (!isset($_POST["mode_paiement"]) || $_POST["mode_paiement"] == ""){
            $_SESSION['login_error'] = 'Une erreur est survenue lors du choix du mode de paiement.';
            header('Location: index.php?route=modePaiment');
            exit;
        }
        $modePaiment = $_POST["mode_paiement"];

        $modePaiement = $modePaiement ?? ($_POST['mode_paiement'] ?? 'carte_bancaire');
        if (!in_array($modePaiement, ['carte_bancaire', 'paypal', 'virement'], true)) {$modePaiement = 'carte_bancaire';
        }

        // Données pré-remplissables optionnelles pour la carte bancaire
        $carteTitulaire =$carteTitulaire ?? ($_POST['carte_titulaire'] ?? '');$carteNumero = $carteNumero ?? ($_POST['carte_numero'] ?? '');
        $carteExpiration =$carteExpiration ?? ($_POST['carte_expiration'] ?? '');$carteCvv = $carteCvv ?? ($_POST['carte_cvv'] ?? '');

        // Informations optionnelles pour PayPal / virement
        $paypalEmail = $paypalEmail ?? ($_POST['paypal_email'] ?? '');
        $montantTotal =$montantTotal ?? null;
        $referenceVirement =$referenceVirement ?? null;
        $ibanVirement =$ibanVirement ?? null;
        $bicVirement =$bicVirement ?? null;
        $beneficiaireVirement =$beneficiaireVirement ?? null;

        include __DIR__ . '/../include/head.php';
        include __DIR__ . '/../include/header.php';
        include __DIR__ . '/../Vue/VuePaiment.php';
        include __DIR__ . '/../include/footer.php';
    }

    
}
?>