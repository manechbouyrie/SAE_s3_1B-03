<?php
require_once __DIR__ . '/../Modele/modeleAccessoire.php';

class ControleurAccessoire {
    private $modeleAccessoire;

    public function __construct() {
        $this->modeleAccessoire = new modeleAccessoire();
    }

    public function read(): void {
        $pageTitle = $this->modeleAccessoire->getTitre();

        include __DIR__ . '/../include/head.php';
        include __DIR__ . '/../include/header.php';
        include __DIR__ . '/../Vue/VueAccessoire.php';
        include __DIR__ . '/../include/footer.php';
    }
}
?>