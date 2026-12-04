<?php
require_once __DIR__ . '/../Modele/modelePageNavigation.php';

class ControleurPageNavigation {
    private $modelePageNavigation;

    public function __construct() {
        $this->modelePageNavigation = new modelePageNavigation();
    }

    public function read(string $route): void {
        $pageTitle = $this->modelePageNavigation->getTitre($route);

        include __DIR__ . '/../include/head.php';
        include __DIR__ . '/../include/header.php';
        include __DIR__ . '/../Vue/VuePageNavigation.php';
        include __DIR__ . '/../include/footer.php';
    }
}
?>