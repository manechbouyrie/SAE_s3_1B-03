<?php
require_once __DIR__ . '/../Modele/modeleCommande.php';

class ControleurCommande {
    private modeleCommande $modeleCommande;

    public function __construct() {
        $this->modeleCommande = new modeleCommande();
    }

    public function read(): void {
        $panier = $this->modeleCommande->getArticles($_SESSION['user']->getId());
        if ($panier === null) {
            $_SESSION['changes_error'] = 'Panier indisponible pour le moment. Réessayez plus tard.';
            header('Location: index.php?route=home');
            exit;
        }
        $totalGeneral = 0.0;
        if($panier->isEmpty()){
            header('Location: index.php?route=panier');
            exit;
        }
        $articles = $panier->getArticles();

        include __DIR__ . '/../include/head.php';
        include __DIR__ . '/../include/header.php';
        include __DIR__ . '/../Vue/VueCommande.php';
        include __DIR__ . '/../include/footer.php';
    }

    public function do_ValiderCommande(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['commande-valide']) && $_POST['commande-valide'] === 'yes') {
            // Ici, vous pouvez ajouter la logique pour valider la commande, par exemple :
            // - Vérifier que le panier n'est pas vide
            // - Créer une nouvelle commande dans la base de données
            // - Vider le panier après validation

            // Pour l'instant, nous allons simplement vider le panier et rediriger vers une page de confirmation.
            $panier = $this->modeleCommande->getArticles($_SESSION['user']->getId());
            if ($panier === null) {
                $_SESSION['changes_error'] = 'Panier indisponible pour le moment. Réessayez plus tard.';
                header('Location: index.php?route=home');
                exit;
            }
            if($panier->isEmpty()){
            header('Location: index.php?route=panier');
            exit;
            }
            $totalGeneral = 0.0;
            $articles = $panier->getArticles();

            foreach ($articles as $produit){
                            /** @var Produit $produit */
                            $quantite = (int) ($panier->getQuantites()[$produit->getId()] ?? 1);
                            $prixUnitaire = (float) $produit->getPrix();
                            $sousTotal = $prixUnitaire * $quantite;
                            $totalGeneral += $sousTotal;
            }
            
            $_SESSION['total_commande'] = $totalGeneral;
            $_SESSION['commande'] = $panier;
            $_SESSION['commande_validee'] = true; // Vous pouvez utiliser cette variable pour afficher un message de confirmation
            header('Location: index.php?route=confirmation-commande');
            exit;
        } else {
            // Si la requête n'est pas valide, redirigez vers la page de commande
            header('Location: index.php?route=commander');
            exit;
        }
    }
}
?>