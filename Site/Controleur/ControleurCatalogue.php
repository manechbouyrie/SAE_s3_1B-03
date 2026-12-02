<?php include_once __DIR__ . '/../Modele/modeleCatalogue.php';
class ControleurCatalogue {
    private $modeleCatalogue;
public function __construct() {
    $this->modeleCatalogue = new modeleCatalogue();
}
public function read() {
    $vlistItems = $this->modeleCatalogue->getListItems();
    //if (isset($_GET['categorie']) || isset($_GET['prix']) || isset($_GET['nouveaute']) || isset($_GET['recherche']) || isset($_GET['orderby'])){
    //    $vlistItems = $this->modeleCatalogue->getListProduitsTrier();
    //}
    //else{
    //    $vlistProduits = $this->modeleCatalogue->getListProduits();
    //}
    include __DIR__ . '/../include/header.php';
    include __DIR__ . '/../Vue/VueCatalogue.php';
    include __DIR__ . '/../include/footer.php';
}
}
?>