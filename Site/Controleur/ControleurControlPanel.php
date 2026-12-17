<?php
require_once __DIR__ . '/../Modele/modeleControlPanel.php';

class ControleurControlPanel {
    private modeleControlPanel $modeleControlPanel;

    public function __construct() {
        $this->modeleControlPanel = new modeleControlPanel();
    }

    public function read(): void {
        
        include __DIR__ . '/../include/head.php';
        include __DIR__ . '/../include/header.php';
        include __DIR__ . '/../Vue/VueControlPanel.php';
        include __DIR__ . '/../include/footer.php';
    }
}
?>