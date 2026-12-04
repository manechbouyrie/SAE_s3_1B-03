<?php
require_once __DIR__ . '/../Modele/modeleInitiation.php';

class ControleurInitiation {
    private $modeleInitiation;

    public function __construct() {
        $this->modeleInitiation = new modeleInitiation();
    }

    public function read(): void {
        $pageTitle = $this->modeleInitiation->getTitre();

        include __DIR__ . '/../include/head.php';
        include __DIR__ . '/../include/header.php';
        include __DIR__ . '/../Vue/VueInitiation.php';
        include __DIR__ . '/../include/footer.php';
    }
}
?>