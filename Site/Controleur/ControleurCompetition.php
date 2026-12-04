<?php
require_once __DIR__ . '/../Modele/modeleCompetition.php';

class ControleurCompetition {
    private $modeleCompetition;

    public function __construct() {
        $this->modeleCompetition = new modeleCompetition();
    }

    public function read(): void {
        $pageTitle = $this->modeleCompetition->getTitre();

        include __DIR__ . '/../include/head.php';
        include __DIR__ . '/../include/header.php';
        include __DIR__ . '/../Vue/VueCompetition.php';
        include __DIR__ . '/../include/footer.php';
    }
}
?>