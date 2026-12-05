<?php
require_once __DIR__ . '/../Modele/modeleCompte.php';

class ControleurCompte {
    private modeleCompte $modeleCompte;

    public function __construct() {
        $this->modeleCompte = new modeleCompte();
    }

    public function read(): void {
        $user = ($_SESSION['user'] instanceof Compte) ? $_SESSION['user'] : null;

        $prenom = ($user instanceof Compte) ? $user->getPrenom() : 'N';
        $nom = ($user instanceof Compte) ? $user->getNom() : '';
        $email = ($user instanceof Compte) ? $user->getEmail() : '';
        $telephone = ($user instanceof Compte) ? $user->getNumeroTelephone() : '';
        $ptsFidelite = ($user instanceof Compte) ? $user->getPtsFidelite() : 0;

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
}
?>