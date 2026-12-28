<?php include_once __DIR__ . '/../Modele/modeleCatalogue.php';
class ControleurCatalogue {
    private $modeleCatalogue;
public function __construct() {
    $this->modeleCatalogue = new modeleCatalogue();
}
public function read() {
    $vlistItems = $this->modeleCatalogue->getListItemsTrier($_GET);
    include __DIR__ . '/../include/header.php';
    include __DIR__ . '/../Vue/VueCatalogue.php';
    include __DIR__ . '/../include/footer.php';
}

public function readRecherche() {
    $query = trim(is_string($_GET['recherche'] ?? null) ? $_GET['recherche'] : '');
    $vlistItems = $this->modeleCatalogue->getListItemsTrier(['recherche' => $query]);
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