<?php
require_once __DIR__ . '/../Modele/modeleLivraison.php';

class ControleurLivraison {
    private $modeleLivraison;

    public function __construct() {
        $this->modeleLivraison = new modeleLivraison();
    }

    public function read(): void {
        if (!isset($_SESSION['commande_validee']) || $_SESSION['commande_validee'] != 'true'){
            header('Location: index.php?route=home');
            exit;
        }

        $adresseModel = ($_SESSION['user'] instanceof Compte)
        ? $this->modeleLivraison->getAdresseByCompteId($_SESSION['user']->getId())
        : null;
        $nomComplet = $_SESSION['user']->getNom() . ' ' . $_SESSION['user']->getPrenom() ?? '';
        $adresse = ($adresseModel instanceof Adresse) ? (string) $adresseModel->getAdresse() : '';
        $codePostal = ($adresseModel instanceof Adresse) ? (string) $adresseModel->getCodePostal() : '';
        $ville = ($adresseModel instanceof Adresse) ? (string) $adresseModel->getVille() : '';
        $pays = ($adresseModel instanceof Adresse) ? (string) $adresseModel->getPays() : ''; 

        include __DIR__ . '/../include/head.php';
        include __DIR__ . '/../include/header.php';
        include __DIR__ . '/../Vue/VueLivraison.php';
        include __DIR__ . '/../include/footer.php';
    }

    public function do_livraison(){
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['commande_validee']) && $_SESSION['commande_validee'] == 'true'){
            $adresseLivraison = "";
            $adresseFacturation = "";

            
            if(isset($_POST['livraison_nom']) 
            && isset($_POST['livraison_adresse'])
            && isset($_POST['livraison_code_postal']) 
            && isset($_POST['livraison_pays'])
            && isset($_POST['livraison_ville'])
            && $_POST['livraison_nom'] != ""
            && $_POST['livraison_adresse'] != ""
            && $_POST['livraison_code_postal'] != ""
            && $_POST['livraison_pays'] != ""
            && $_POST['livraison_ville'] != ""){
                $codePostal = $_POST['livraison_code_postal'];
                $ville = $_POST['livraison_ville'];
                $pays = $_POST['livraison_pays'];
                $adresse = $_POST['livraison_adresse'];

                if (!preg_match('/^\d{5}$/', $codePostal)) {
            $_SESSION['changes_error'] = 'Le code postal de livraison doit contenir exactement 5 chiffres.';
            header('Location: index.php?route=confirmation-commande');
            exit;
        }
        
        if (!preg_match('/^[a-zA-Z\s\-]+$/', $ville)) {
            $_SESSION['changes_error'] = 'Le nom de la ville de livraison ne doit contenir que des lettres, des espaces et des tirets.';
            header('Location: index.php?route=confirmation-commande');
            exit;
        }

        if (!preg_match('/^[a-zA-Z\s\-]+$/', $pays)) {
            $_SESSION['changes_error'] = 'Le nom du pays de livraison ne doit contenir que des lettres, des espaces et des tirets.';
            header('Location: index.php?route=confirmation-commande');
            exit;
        }
            $nom = $_POST['livraison_nom'];
            $_SESSION['adresseLivraison'] = new Adresse(1, $adresse, $codePostal, $ville, $pays);
            $_SESSION['adresseLivraisonNom'] = $nom;

            if($_POST['facturation_differente'] == 1){
                if(isset($_POST['facturation_nom']) 
            && isset($_POST['facturation_adresse'])
            && isset($_POST['facturation_code_postal']) 
            && isset($_POST['facturation_pays'])
            && isset($_POST['facturation_ville'])
            && $_POST['facturation_nom'] != ""
            && $_POST['facturation_adresse'] != ""
            && $_POST['facturation_code_postal'] != ""
            && $_POST['facturation_pays'] != ""
            && $_POST['facturation_ville'] != ""){
                $codePostal = $_POST['facturation_code_postal'];
                $ville = $_POST['facturation_ville'];
                $pays = $_POST['facturation_pays'];
                $adresse = $_POST['facturation_adresse'];

                if (!preg_match('/^\d{5}$/', $codePostal)) {
            $_SESSION['changes_error'] = 'Le code postal de facturation doit contenir exactement 5 chiffres.';
            header('Location: index.php?route=confirmation-commande');
            exit;
        }
        
        if (!preg_match('/^[a-zA-Z\s\-]+$/', $ville)) {
            $_SESSION['changes_error'] = 'Le nom de la ville de facturation ne doit contenir que des lettres, des espaces et des tirets.';
            header('Location: index.php?route=confirmation-commande');
            exit;
        }

        if (!preg_match('/^[a-zA-Z\s\-]+$/', $pays)) {
            $_SESSION['changes_error'] = 'Le nom du pays de facturation ne doit contenir que des lettres, des espaces et des tirets.';
            header('Location: index.php?route=confirmation-commande');
            exit;
        }

                $_SESSION['adresseFacturation'] = new Adresse(1, $adresse, $codePostal, $ville, $pays);
                $nom = $_POST['facturation_nom'];
                $_SESSION['adresseFacturationNom'] = $nom;
            }
                else{
                    $_SESSION['changes_error'] = 'Adresse de facturation non valide';
                    header('Location: index.php?route=confirmation-commande');
                    exit;
                }
            }
            else {
                $_SESSION['adresseFacturation'] = $_SESSION['adresseLivraison'];
                $_SESSION['adresseFacturationNom'] = $nom;
            }
                header('Location: index.php?route=modePaiment');
                exit;
            }
        }
        header('Location: index.php?route=home');
        exit;
    }
}
?>