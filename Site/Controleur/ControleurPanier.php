<?php
require_once __DIR__ . '/../Modele/modelePanier.php';
require_once __DIR__ . '/../Objet/Panier.php';

class ControleurPanier {
    private modelePanier $modelePanier;

    public function __construct() {
        $this->modelePanier = new modelePanier();
    }

    public function read(): void {
    if(isset($_SESSION['acces']) && $_SESSION['acces'] == 'yes'){
        $session = True;
    }
    else{
        $session = False;
    }
    if($session){
        
        $panier = $this->modelePanier->getArticles($_SESSION['user']->getId());
    }
    else {
    if(isset($_SESSION['panier'])){
        $panier = $_SESSION['panier'];
    }
    else{$panier = new Panier([], []);}
    }
        
        if ($panier === null) {
            $_SESSION['changes_error'] = 'Panier indisponible pour le moment. Réessayez plus tard.';
            header('Location: index.php?route=home');
            exit;
        }
        $totalGeneral = 0.0;
        $articles = $panier->getArticles();
        
        include __DIR__ . '/../include/head.php';
        include __DIR__ . '/../include/header.php';
        include __DIR__ . '/../Vue/VuePanier.php';
        include __DIR__ . '/../include/footer.php';
    }

    public function do_ModifierQuantite(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $idProduit = (int) ($_POST['id_produit'] ?? 0);
            // false si la saisie n'est pas un nombre entier
            $nouvelleQuantite = filter_var($_POST['quantite'] ?? null, FILTER_VALIDATE_INT);

            if ($nouvelleQuantite === false) {
                $_SESSION['changes_error'] = 'Quantité invalide.';
            } else {
                $panier = $this->modelePanier->getArticles($_SESSION['user']->getId());
                // Panne : la page panier, où l'on redirige, affichera le message
                $articles = $panier === null ? [] : $panier->getArticles();

                if (isset($articles[$idProduit])) {
                    if ($nouvelleQuantite > 0) {
                        $resultat = $this->modelePanier->updateQuantite($_SESSION['user']->getId(), $idProduit, $nouvelleQuantite);
                    } else {
                        $resultat = $this->modelePanier->removeArticle($_SESSION['user']->getId(), $idProduit) ? 'ok' : 'erreur';
                    }
                    if ($resultat === 'ok') {
                        $_SESSION['changes_ok'] = 'Quantité mise à jour avec succès.';
                    } elseif ($resultat === 'stock') {
                        $_SESSION['changes_error'] = 'Stock insuffisant pour cette quantité.';
                    } else {
                        $_SESSION['changes_error'] = 'Erreur lors de la mise à jour de la quantité.';
                    }
                }
            }
        }
        header('Location: index.php?route=panier');
        exit;
    }
    function do_SupprimerArticle(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $idProduit = $_POST['id_produit'] ?? null;

            if ($idProduit !== null) {
                $ok = $this->modelePanier->removeArticle($_SESSION['user']->getId(), $idProduit);
                if ($ok) {
                    $_SESSION['changes_ok'] = 'Article supprimé avec succès.';
                } else {
                    $_SESSION['changes_error'] = 'Erreur lors de la suppression de l\'article.';
                }
            }
        }
        header('Location: index.php?route=panier');
        exit;
    }

    function do_ViderPanier(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $ok = $this->modelePanier->viderPanier($_SESSION['user']->getId());
            if ($ok) {
                $_SESSION['changes_ok'] = 'Panier vidé avec succès.';
            } else {
                $_SESSION['changes_error'] = 'Erreur lors de la suppression des articles du panier.';
            }
        }
        header('Location: index.php?route=home');
        exit;
    }

    public function do_Ajouter(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $idProduit = (int) ($_POST['id_produit'] ?? 0);
            $resultat = $this->modelePanier->ajouterArticle($_SESSION['user']->getId(), $idProduit, 1);

            if ($resultat === 'ok') {
                $_SESSION['changes_ok'] = 'Produit ajouté au panier.';
            } elseif ($resultat === 'stock') {
                $_SESSION['changes_error'] = 'Stock insuffisant pour ajouter ce produit.';
            } elseif ($resultat === 'introuvable') {
                $_SESSION['changes_error'] = 'Produit introuvable.';
            } else {
                $_SESSION['changes_error'] = 'Erreur lors de l\'ajout au panier.';
            }
        }
        header('Location: index.php?route=catalogue');
        exit;
    }

    public function do_AjouterNotConnected(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $idProduit = (int) ($_POST['id_produit'] ?? 0);
            if (!isset($_SESSION['panier'])){
                $_SESSION['panier'] = new Panier([],[]);
            }
            $produit = $this->modelePanier->getProduitById($idProduit);
            $deja = $_SESSION['panier']->getQuantites()[$idProduit] ?? 0;

            if ($produit === null) {
                $_SESSION['changes_error'] = 'Produit introuvable.';
            } elseif ($deja + 1 > (int) $produit->getStock()) {
                $_SESSION['changes_error'] = 'Stock insuffisant pour ajouter ce produit.';
            } else {
                $_SESSION['panier']->ajouterArticle($produit);
                $_SESSION['changes_ok'] = 'Produit ajouté au panier.';
            }
        }
        header('Location: index.php?route=catalogue');
        exit;
    }

    public function do_ModifierQuantiteNotConnected(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $idProduit = (int) ($_POST['id_produit'] ?? 0);
            // false si la saisie n'est pas un nombre entier
            $nouvelleQuantite = filter_var($_POST['quantite'] ?? null, FILTER_VALIDATE_INT);

            if ($nouvelleQuantite === false) {
                $_SESSION['changes_error'] = 'Quantité invalide.';
            } elseif (isset($_SESSION['panier']) && isset($_SESSION['panier']->getArticles()[$idProduit])) {
                $articles = $_SESSION['panier']->getArticles();
                $quantites = $_SESSION['panier']->getQuantites();
                // Le stock est relu en base : celui gardé en session peut être ancien
                $produit = $this->modelePanier->getProduitById($idProduit);

                if ($nouvelleQuantite <= 0) {
                    unset($articles[$idProduit], $quantites[$idProduit]);
                    $_SESSION['changes_ok'] = 'Quantité mise à jour avec succès.';
                } elseif ($produit === null) {
                    $_SESSION['changes_error'] = 'Erreur lors de la mise à jour de la quantité.';
                } elseif ($nouvelleQuantite > (int) $produit->getStock()) {
                    $_SESSION['changes_error'] = 'Stock insuffisant pour cette quantité.';
                } else {
                    $quantites[$idProduit] = $nouvelleQuantite;
                    $_SESSION['changes_ok'] = 'Quantité mise à jour avec succès.';
                }
                $_SESSION['panier']->setArticles($articles);
                $_SESSION['panier']->setQuantites($quantites);
            }
        }
        header('Location: index.php?route=panier');
        exit;
    }

    public function do_SupprimerArticleNotConnected(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $idProduit = (int) ($_POST['id_produit'] ?? 0);

            if (isset($_SESSION['panier'])) {
                $articles = $_SESSION['panier']->getArticles();
                $quantites = $_SESSION['panier']->getQuantites();
                unset($articles[$idProduit], $quantites[$idProduit]);
                $_SESSION['panier']->setArticles($articles);
                $_SESSION['panier']->setQuantites($quantites);
                $_SESSION['changes_ok'] = 'Article supprimé avec succès.';
            }
        }
        header('Location: index.php?route=panier');
        exit;
    }

    public function do_ViderPanierNotConnected(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            unset($_SESSION['panier']);
            $_SESSION['changes_ok'] = 'Panier vidé avec succès.';
        }
        header('Location: index.php?route=home');
        exit;
    }
}
?>