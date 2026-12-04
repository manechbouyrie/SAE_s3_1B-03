<?php
require_once __DIR__ . '/../Modele/modeleCompte.php';

class ControleurCompte {
    private $modeleCompte;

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

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            header('Location: index.php?route=inscription');
            exit;
        }

        $nom = trim($_POST['nom'] ?? '');
        $prenom = trim($_POST['prenom'] ?? '');
        $numTelephone = trim($_POST['numTelephone'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $mot_de_passe = $_POST['mot_de_passe'] ?? '';
        $confirmation_mot_de_passe = $_POST['confirmation_mot_de_passe'] ?? '';

        if ($nom === '' || $prenom === '' || $email === '' || $mot_de_passe === '' || $confirmation_mot_de_passe === '') {
            $_SESSION['login_error'] = 'Veuillez remplir tous les champs obligatoires.';
            header('Location: index.php?route=inscription');
            exit;
        }

        if ($mot_de_passe !== $confirmation_mot_de_passe) {
            $_SESSION['login_error'] = 'Les mots de passe ne correspondent pas.';
            header('Location: index.php?route=inscription');
            exit;
        }

        if (isset($_POST['numTelephone']) && !preg_match('/^\d{10}$/', $numTelephone)) {
            $_SESSION['login_error'] = 'Le numéro de téléphone doit contenir exactement 10 chiffres.';
            header('Location: index.php?route=inscription');
            exit;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['login_error'] = 'Adresse e-mail invalide.';
            header('Location: index.php?route=inscription');
            exit;
        }

        $compte = $modeleCompte->modifCompte($_SESSION['user']->getId(), $nom, $prenom, $email, $numTelephone, $mot_de_passe);
        $_SESSION['user'] = $compte;

        if ($success) {
            header('Location: index.php?route=connexion');
        } else {
            $_SESSION['login_error'] = 'Une erreur est survenue lors de l\'inscription.';
            header('Location: index.php?route=inscription');
        }
        exit;
    }
}
?>