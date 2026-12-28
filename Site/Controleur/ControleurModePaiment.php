<?php
require_once __DIR__ . '/../Modele/modeleModePaiement.php';

class ControleurModePaiment {

    private modeleModePaiement $modeleModePaiement;

    public function __construct() {
        $this->modeleModePaiement = new modeleModePaiement();
        if (!isset($_SESSION['commande_validee']) || $_SESSION['commande_validee'] != 'true'){
            header('Location: index.php?route=home');
            exit;
        }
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
        $adresseFacturation = $_SESSION['adresseFacturation'];
        $adresseFacturationNom = $_SESSION['adresseFacturationNom'];
        $facturationDifferente = $adresseFacturation != $adresseLivraison || $adresseFacturationNom !== $adresseLivraisonNom;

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
        $montantTotal = $_SESSION['total_commande'];

        include __DIR__ . '/../include/head.php';
        include __DIR__ . '/../include/header.php';
        include __DIR__ . '/../Vue/VuePaiment.php';
        include __DIR__ . '/../include/footer.php';
    }
    
    function traiterPaiement() {
    $modePaiement = $_POST['mode_paiement'];

    switch ($modePaiement) {
        case 'carte_bancaire':
            $titulaire  = trim((string) ( $_POST['carte_titulaire'] ?? ''));
            $numeroRaw  = trim((string) ( $_POST['carte_numero'] ?? ''));
            $numero     = preg_replace('/\s+/', '', $numeroRaw) ?? '';
            $expiration = trim((string) ( $_POST['carte_expiration'] ?? ''));
            $cvv        = trim((string) ( $_POST['carte_cvv'] ?? ''));

            if ($titulaire === '') {
                $_SESSION['changes_error'] = "Le titulaire de la carte est obligatoire.";
                header('Location: index.php?route=do-paiement');
                    exit;
            }

            if (!preg_match('/^\d{13,19}$/', $numero)) {
                $_SESSION['changes_error'] = "Le numéro de carte doit contenir entre 13 et 19 chiffres.";
                header('Location: index.php?route=do-paiement');
                    exit;
            }

            if (!preg_match('/^(0[1-9]|1[0-2])\/\d{2}$/', $expiration, $matches)) {
                $_SESSION['changes_error'] = "La date d'expiration doit être au format MM/AA.";
                header('Location: index.php?route=do-paiement');
                    exit;
            } else {
                $mois  = (int) $matches[1];
                $annee = 2000 + (int) substr($expiration, 3, 2);

                // Dernier jour du mois d'expiration
                $dernierJourMois = (int) date('t', mktime(0, 0, 0, $mois, 1, $annee));
                $dateExpiration = DateTime::createFromFormat(
                    'Y-m-d',
                    sprintf('%04d-%02d-%02d', $annee, $mois, $dernierJourMois)
                );
                $aujourdHui = new DateTime('today');

                if (!$dateExpiration || $dateExpiration < $aujourdHui) {
                    $_SESSION['changes_error'] = "La carte bancaire est expirée.";
                    header('Location: index.php?route=do-paiement');
                    exit;
                }
            }

            if (!preg_match('/^\d{3,4}$/', $cvv)) {
                $_SESSION['changes_error'] = "Le cryptogramme (CVV) doit contenir 3 ou 4 chiffres.";
                header('Location: index.php?route=do-paiement');
                    exit;
            }

            break;

        case 'paypal':
            $email = $_POST['paypal_email'] ?? '';

            if ($email === '') {
                $_SESSION['changes_error'] = "L'adresse e-mail PayPal est obligatoire.";
                header('Location: index.php?route=home');
                exit;
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $_SESSION['changes_error'] = "L'adresse e-mail PayPal n'est pas valide.";
                header('Location: index.php?route=do-paiement');
                exit;
            }

            break;

        case 'virement':
            $beneficiaire = trim((string) ($_POST['virement_beneficiaire'] ?? ''));
            $ibanRaw      = strtoupper(trim((string) ($_POST['virement_iban'] ?? '')));
            $iban         = preg_replace('/\s+/', '', $ibanRaw) ?? '';
            $bic          = strtoupper(preg_replace('/\s+/', '', trim((string) ($_POST['virement_bic'] ?? ''))) ?? '');

            if ($beneficiaire === '' || $iban === '') {
                $_SESSION['changes_error'] = "Le bénéficiaire et l'IBAN sont obligatoires.";
                header('Location: index.php?route=do-paiement');
                exit;
            }

            // Le BIC reste facultatif
            if (!preg_match('/^[A-Z]{2}\d{2}[A-Z0-9]{11,30}$/', $iban)) {
                $_SESSION['changes_error'] = "Le format de l'IBAN semble invalide.";
                header('Location: index.php?route=do-paiement');
                    exit;
            }

            if ($bic !== '' && !preg_match('/^[A-Z]{6}[A-Z0-9]{2}([A-Z0-9]{3})?$/', $bic)) {
                $_SESSION['changes_error'] = "Le format du BIC est invalide.";
                header('Location: index.php?route=do-paiement');
                exit;
            }

            break;

        default:
            $_SESSION['changes_error'] = "Mode de paiement non reconnu.";
            header('Location: index.php?route=do-paiement');
            exit;
            break;
    }
    $adresseLivraison = $_SESSION['adresseLivraison']->getAdresse()." ".$_SESSION['adresseLivraison']->getCodePostal()." ".$_SESSION['adresseLivraison']->getVille()." ".$_SESSION['adresseLivraison']->getPays()." ".$_SESSION['adresseLivraisonNom'];
    $adresseFacturation = $_SESSION['adresseFacturation']->getAdresse()." ".$_SESSION['adresseFacturation']->getCodePostal()." ".$_SESSION['adresseFacturation']->getVille()." ".$_SESSION['adresseFacturation']->getPays()." ".$_SESSION['adresseFacturationNom'];

    $commande = $this->modeleModePaiement->creerCommande(
        $_SESSION['user']->getId(), $adresseLivraison, $adresseFacturation,
        (string) $_SESSION['user']->getNumeroTelephone(), $_SESSION['commande'],
        strtoupper($modePaiement));

    if ($commande != null){
        unset($_SESSION['adresseLivraison']);
        unset($_SESSION['adresseLivraisonNom']);
        unset($_SESSION['adresseFacturation']);
        unset($_SESSION['adresseFacturationNom']);
        unset($_SESSION['total_commande']);
        unset($_SESSION['commande']);
        unset($_SESSION['commande_validee']);
        $_SESSION['changes_ok'] = "Commande validé, numéro de commande : ".$commande;
        header('Location: index.php?route=home');
        exit;
    }
    else {
        $_SESSION['changes_error'] = $this->modeleModePaiement->erreur !== ''
            ? $this->modeleModePaiement->erreur
            : "Problème dans la commande (commande annulée).";
        header('Location: index.php?route=modePaiment');
        exit;
    }
    }
    
}
?>