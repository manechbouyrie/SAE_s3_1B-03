<?php include_once __DIR__ . '/../Modele/modeleCatalogue.php';
class ControleurCatalogue {
    private $modeleCatalogue;
public function __construct() {
    $this->modeleCatalogue = new modeleCatalogue();
}
public function read() {
    $vlistItems = $this->modeleCatalogue->getListItems();
    if (isset($_GET['orderby']) || isset($_GET['recherche']) || isset($_GET['prix_min']) || isset($_GET['prix_max']) || isset($_GET['nouveaute']) || isset($_GET['soldes']) || isset($_GET['categorie'])) {
        $vlistItems = $this->modeleCatalogue->getListItemsTrier();
    }
    else{
        $vlistItems = $this->modeleCatalogue->getListItems();
    }
    include __DIR__ . '/../include/header.php';
    include __DIR__ . '/../Vue/VueCatalogue.php';
    include __DIR__ . '/../include/footer.php';
}

public function readProduit() {
    $idProduit = (int) ($_GET['id'] ?? 0);
    $produit = $this->modeleCatalogue->getProduitById($idProduit);
    include __DIR__ . '/../include/header.php';
    include __DIR__ . '/../Vue/VueProduit.php';
    include __DIR__ . '/../include/footer.php';
}
}
?>