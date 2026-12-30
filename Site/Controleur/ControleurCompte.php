<?php
require_once __DIR__ . '/../Modele/modeleCompte.php';

class ControleurCompte {
    private modeleCompte $modeleCompte;

    public function __construct() {
        $this->modeleCompte = new modeleCompte();
    }

    public function read(): void {
        $user = ($_SESSION['user'] instanceof Compte) ? $_SESSION['user'] : null;
        $adresseCompte = ($user instanceof Compte)
        ? $this->modeleCompte->getAdresseByCompteId($user->getId())
        : null;

        $prenom = ($user instanceof Compte) ? $user->getPrenom() : 'N';
        $nom = ($user instanceof Compte) ? $user->getNom() : '';
        $email = ($user instanceof Compte) ? $user->getEmail() : '';
        $telephone = ($user instanceof Compte) ? $user->getNumeroTelephone() : '';
        $ptsFidelite = ($user instanceof Compte) ? $user->getPtsFidelite() : 0;
        $adresse = ($adresseCompte instanceof Adresse) ? $adresseCompte->getAdresse() : '';
        $codePostal = ($adresseCompte instanceof Adresse) ? $adresseCompte->getCodePostal() : '';
        $ville = ($adresseCompte instanceof Adresse) ? $adresseCompte->getVille() : '';
        $pays = ($adresseCompte instanceof Adresse) ? $adresseCompte->getPays() : '';


        include __DIR__ . '/../include/head.php';
        include __DIR__ . '/../include/header.php';
        include __DIR__ . '/../Vue/VueCompte.php';
        include __DIR__ . '/../include/footer.php';
    }

    public function do_ModifCompte(): void {
        $success = false;
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            $_SESSION['changes_error'] = 'Méthode de requête invalide.';
            header('Location: index.php?route=compte');
            exit;
        }

        $nom = trim($_POST['input-nom'] ?? '');
        $prenom = trim($_POST['input-prenom'] ?? '');
        $numTelephone = trim($_POST['input-telephone'] ?? '');
        $email = trim($_POST['input-email'] ?? '');

        if ($nom === '' || $prenom === '' || $email === '' || $numTelephone === '') {
            $_SESSION['changes_error'] = 'Veuillez remplir tous les champs obligatoires.';
            header('Location: index.php?route=compte');
            exit;
        }

        if (isset($_POST['input-telephone']) && !preg_match('/^\d{10}$/', $numTelephone)) {
            $_SESSION['changes_error'] = 'Le numéro de téléphone doit contenir exactement 10 chiffres.';
            header('Location: index.php?route=compte');
            exit;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['changes_error'] = 'Adresse e-mail invalide.';
            header('Location: index.php?route=compte');
            exit;
        }

        $compte = $this->modeleCompte->modifCompte($_SESSION['user']->getId(), $nom, $prenom, $email, $numTelephone);
        if ($compte === null) {
            $success = false;
        }
        else {
            $success = true;
        }
        
        if ($success) {
            $_SESSION['user'] = $compte;
            $_SESSION['changes_ok'] = 'Les modifications ont été enregistrées avec succès.';
            header('Location: index.php?route=home');
            exit;
        } else {
            $_SESSION['changes_error'] = 'Une erreur est survenue lors de la modification du compte.';
            header('Location: index.php?route=compte');
            exit;
        }
        exit;
    }

    public function do_ModifMdp(): void {
        $success = false;
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            $_SESSION['changes_error'] = 'Méthode de requête invalide.';
            header('Location: index.php?route=compte');
            exit;
        }

        $mot_de_passe = $_POST['input-mdp'] ?? '';
        $confirmation_mot_de_passe = $_POST['input-confirm-mdp'] ?? '';

        if ($mot_de_passe === '' || $confirmation_mot_de_passe === '') {
            $_SESSION['changes_error'] = 'Veuillez remplir tous les champs obligatoires.';
            header('Location: index.php?route=compte');
            exit;
        }

        if ($mot_de_passe !== $confirmation_mot_de_passe) {
            $_SESSION['changes_error'] = 'Les mots de passe ne correspondent pas.';
            header('Location: index.php?route=compte');
            exit;
        }

        $success = $this->modeleCompte->modifMdp($_SESSION['user']->getId(), $mot_de_passe);
        if ($success) {
            $_SESSION['changes_ok'] = 'Le mot de passe a été modifié avec succès.';
            header('Location: index.php?route=home');
            exit;
        } else {
            $_SESSION['changes_error'] = 'Une erreur est survenue lors de la modification du mot de passe.';
            header('Location: index.php?route=compte');
            exit;
        }
        exit;
    }

    public function do_ModifAdresse(): void {
        $success = false;
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            $_SESSION['changes_error'] = 'Méthode de requête invalide.';
            header('Location: index.php?route=compte');
            exit;
        }

        $adresse = trim($_POST['input-adresse'] ?? '');
        $codePostal = trim($_POST['input-codePostal'] ?? '');
        $ville = trim($_POST['input-ville'] ?? '');
        $pays = trim($_POST['input-pays'] ?? '');

        if ($adresse === '' || $codePostal === '' || $ville === '' || $pays === '') {
            $_SESSION['changes_error'] = 'Veuillez remplir tous les champs obligatoires.';
            header('Location: index.php?route=compte');
            exit;
        }

        if (!preg_match('/^\d{5}$/', $codePostal)) {
            $_SESSION['changes_error'] = 'Le code postal doit contenir exactement 5 chiffres.';
            header('Location: index.php?route=compte');
            exit;
        }
        
        if (!preg_match('/^[a-zA-Z\s\-]+$/', $ville)) {
            $_SESSION['changes_error'] = 'Le nom de la ville ne doit contenir que des lettres, des espaces et des tirets.';
            header('Location: index.php?route=compte');
            exit;
        }

        if (!preg_match('/^[a-zA-Z\s\-]+$/', $pays)) {
            $_SESSION['changes_error'] = 'Le nom du pays ne doit contenir que des lettres, des espaces et des tirets.';
            header('Location: index.php?route=compte');
            exit;
        }

        $adresseModifiee = $this->modeleCompte->modifAdresse($_SESSION['user']->getId(), $adresse, $codePostal, $ville, $pays);
        if ($adresseModifiee) {
            $_SESSION['changes_ok'] = 'L\'adresse a été modifiée avec succès.';
            header('Location: index.php?route=home');
            exit;
        } else {
            $_SESSION['changes_error'] = 'Une erreur est survenue lors de la modification de l\'adresse.';
            header('Location: index.php?route=compte');
            exit;
        }
        exit;
    }

    public function do_SuppressionCompte(): void {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            $_SESSION['changes_error'] = 'Méthode de requête invalide.';
            header('Location: index.php?route=compte');
            exit;
        }

        $resultat = $this->modeleCompte->supprimerCompte($_SESSION['user']->getId());
        if ($resultat === 'ok') {
            session_destroy();
            header('Location: index.php?route=home');
            exit;
        } else {
            $_SESSION['changes_error'] = $resultat === 'commandes'
                ? 'Ce compte a des commandes en cours : il ne peut pas être supprimé.'
                : 'Une erreur est survenue lors de la suppression du compte.';
            header('Location: index.php?route=compte');
            exit;
        }
    }
}
?>