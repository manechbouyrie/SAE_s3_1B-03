<?php
require_once __DIR__ . '/../Modele/modeleCompte.php';

class ControleurCompte {
    private $modeleCompetition;

    public function __construct() {
        $this->modeleCompetition = new modeleCompte();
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
}
?>