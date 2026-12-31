<?php
require_once __DIR__ . '/../Modele/modeleHistorique.php';

class ControleurHistorique {
    private modeleHistorique $modeleHistorique;

    public function __construct() {
        $this->modeleHistorique = new modeleHistorique();
    }

    public function read(): void {
        // L'identifiant vient de la session : un client ne voit que ses commandes
        $commandes = $this->modeleHistorique->getCommandes($_SESSION['user']->getId());
        if ($commandes === null) {
            $_SESSION['changes_error'] = 'Historique indisponible pour le moment. Réessayez plus tard.';
            header('Location: index.php?route=home');
            exit;
        }

        include __DIR__ . '/../include/head.php';
        include __DIR__ . '/../include/header.php';
        include __DIR__ . '/../Vue/VueHistorique.php';
        include __DIR__ . '/../include/footer.php';
    }
}
?>
