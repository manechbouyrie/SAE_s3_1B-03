<?php
require_once __DIR__ . '/../Modele/modeleControlPanel.php';

class ControleurControlPanel {
    private modeleControlPanel $modeleControlPanel;

    public function __construct() {
        $this->modeleControlPanel = new modeleControlPanel();
    }

    public function read(): void {
        $categories = $this->modeleControlPanel->getCategories();
        $produits = $this->modeleControlPanel->getProduits();
        $regroupements = $this->modeleControlPanel->getRegroupements();

        // La recherche est un formulaire GET : la page affiche directement son résultat
        $recherche = trim($_GET['q_utilisateur'] ?? '');
        $utilisateurs = $recherche === '' ? [] : $this->modeleControlPanel->rechercher_utilisateur($recherche);

        include __DIR__ . '/../include/head.php';
        include __DIR__ . '/../include/header.php';
        include __DIR__ . '/../Vue/VueControlPanel.php';
        include __DIR__ . '/../include/footer.php';
    }


    public function ajouter_produit(){
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            header('Location: index.php?route=control-panel');
            exit;
        }

        $nom = trim($_POST['nom'] ?? '');
        $prix = trim($_POST['prix'] ?? '');
        $stock = trim($_POST['Stock'] ?? '');
        $categorie = trim($_POST['NomCategorie'] ?? '');
        $coloris = trim($_POST['Coloris'] ?? '');
        $stockMin = trim($_POST['stockMin'] ?? '');
        $stockMax = trim($_POST['stockMax'] ?? '');
        $commentaire = trim($_POST['Commentaire'] ?? '');
        $matiere = trim($_POST['Matiere'] ?? '');
        $taille = trim($_POST['taille'] ?? '');
        $poids = trim($_POST['poids'] ?? '');
        $vitesse = trim($_POST['vitesse'] ?? '');
        $degats = trim($_POST['degats'] ?? '');

        if ($nom === '' || $prix === '' || $stock === '' || $categorie === '' || $coloris === '' || $stockMin === '' || $stockMax === '') {
            $_SESSION['changes_error'] = 'Veuillez remplir tous les champs obligatoires.';
            header('Location: index.php?route=control-panel');
            exit;
        }

        if (!is_numeric($prix) || $prix <= 0) {
            $_SESSION['changes_error'] = 'Le prix doit être un nombre supérieur à 0.';
            header('Location: index.php?route=control-panel');
            exit;
        }

        if (!ctype_digit($stock) || !ctype_digit($stockMin) || !ctype_digit($stockMax) || (int) $stockMin > (int) $stockMax) {
            $_SESSION['changes_error'] = 'Stocks invalides : entiers positifs, minimum inférieur ou égal au maximum.';
            header('Location: index.php?route=control-panel');
            exit;
        }

        // Un champ facultatif laissé vide est enregistré comme NULL
        $success = $this->modeleControlPanel->ajouter_produit(
            $nom, $prix, $stock, $categorie, $coloris, $stockMin, $stockMax,
            $commentaire ?: null, $matiere ?: null, $taille ?: null,
            $poids === '' ? null : $poids,
            $vitesse === '' ? null : $vitesse,
            $degats === '' ? null : $degats
        );

        if ($success) {
            $_SESSION['changes_ok'] = 'Le produit a été ajouté.';
        } else {
            $_SESSION['changes_error'] = "Le produit n'a pas pu être ajouté.";
        }
        header('Location: index.php?route=control-panel');
        exit;
    }

    public function ajouter_categorie(){
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            header('Location: index.php?route=control-panel');
            exit;
        }

        $nom = trim($_POST['NomCategorie'] ?? '');
        $parent = trim($_POST['ParentCategorie'] ?? '');

        if ($nom === '') {
            $_SESSION['changes_error'] = 'Veuillez saisir le nom de la catégorie.';
            header('Location: index.php?route=control-panel');
            exit;
        }

        $success = $this->modeleControlPanel->ajouter_categorie($nom, $parent === '' ? null : $parent);

        if ($success) {
            $_SESSION['changes_ok'] = 'La catégorie a été ajoutée.';
        } else {
            $_SESSION['changes_error'] = "La catégorie n'a pas pu être ajoutée : ce nom existe peut-être déjà.";
        }
        header('Location: index.php?route=control-panel');
        exit;
    }

    public function creer_regroupement(){
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            header('Location: index.php?route=control-panel');
            exit;
        }

        $libelle = trim($_POST['libelle'] ?? '');

        if ($libelle === '') {
            $_SESSION['changes_error'] = 'Veuillez saisir le libellé du regroupement.';
            header('Location: index.php?route=control-panel');
            exit;
        }

        $success = $this->modeleControlPanel->creer_regroupement($libelle);

        if ($success) {
            $_SESSION['changes_ok'] = 'Le regroupement a été créé.';
        } else {
            $_SESSION['changes_error'] = "Le regroupement n'a pas pu être créé : ce libellé existe peut-être déjà.";
        }
        header('Location: index.php?route=control-panel');
        exit;
    }

    public function lier_produit_regroupement(){
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            header('Location: index.php?route=control-panel');
            exit;
        }

        $idProduit = trim($_POST['IdProduit'] ?? '');
        $idRegroupement = trim($_POST['IdRegroupement'] ?? '');

        if (!ctype_digit($idProduit) || !ctype_digit($idRegroupement)) {
            $_SESSION['changes_error'] = 'Veuillez choisir un produit et un regroupement.';
            header('Location: index.php?route=control-panel');
            exit;
        }

        $success = $this->modeleControlPanel->lier_produit_regroupement($idProduit, $idRegroupement);

        if ($success) {
            $_SESSION['changes_ok'] = 'Le produit a été associé au regroupement.';
        } else {
            $_SESSION['changes_error'] = "Association impossible : elle existe peut-être déjà.";
        }
        header('Location: index.php?route=control-panel');
        exit;
    }

    public function ajouter_composition(){
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            header('Location: index.php?route=control-panel');
            exit;
        }

        $idPack = trim($_POST['IdPack'] ?? '');
        $idProduit = trim($_POST['IdProduit'] ?? '');
        $qte = trim($_POST['qte'] ?? '');

        if (!ctype_digit($idPack) || !ctype_digit($idProduit) || $idPack === $idProduit || !ctype_digit($qte) || (int) $qte < 1) {
            $_SESSION['changes_error'] = 'Choisissez un pack, un autre produit et une quantité d\'au moins 1.';
            header('Location: index.php?route=control-panel');
            exit;
        }

        $success = $this->modeleControlPanel->ajouter_composition($idPack, $idProduit, $qte);

        if ($success) {
            $_SESSION['changes_ok'] = 'Le produit a été ajouté au pack.';
        } else {
            $_SESSION['changes_error'] = "Ajout au pack impossible : ce produit y est peut-être déjà.";
        }
        header('Location: index.php?route=control-panel');
        exit;
    }

    public function lier_produits_apparentes(){
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            header('Location: index.php?route=control-panel');
            exit;
        }

        $idProduit1 = trim($_POST['IdProduit1'] ?? '');
        $idProduit2 = trim($_POST['IdProduit2'] ?? '');

        if (!ctype_digit($idProduit1) || !ctype_digit($idProduit2) || $idProduit1 === $idProduit2) {
            $_SESSION['changes_error'] = 'Veuillez choisir deux produits différents.';
            header('Location: index.php?route=control-panel');
            exit;
        }

        $success = $this->modeleControlPanel->lier_produits_apparentes($idProduit1, $idProduit2);

        if ($success) {
            $_SESSION['changes_ok'] = 'Les deux produits sont liés.';
        } else {
            $_SESSION['changes_error'] = "Liaison impossible : elle existe peut-être déjà.";
        }
        header('Location: index.php?route=control-panel');
        exit;
    }

    public function supprimer_utilisateur(){
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            header('Location: index.php?route=control-panel');
            exit;
        }

        $idUser = trim($_POST['IdUser'] ?? '');

        if (!ctype_digit($idUser)) {
            $_SESSION['changes_error'] = 'Utilisateur invalide.';
            header('Location: index.php?route=control-panel');
            exit;
        }

        // Supprimer son propre compte client laisserait une session sans utilisateur
        if ((int) $idUser === (int) $_SESSION['user']->getId()) {
            $_SESSION['changes_error'] = 'Vous ne pouvez pas supprimer le compte avec lequel vous êtes connecté.';
            header('Location: index.php?route=control-panel');
            exit;
        }

        $resultat = $this->modeleControlPanel->supprimer_utilisateur($idUser);

        if ($resultat === 'ok') {
            $_SESSION['changes_ok'] = "L'utilisateur a été supprimé.";
        } else {
            $_SESSION['changes_error'] = $resultat === 'commandes'
                ? 'Ce compte a des commandes en cours : il ne peut pas être supprimé.'
                : "L'utilisateur n'a pas pu être supprimé.";
        }
        header('Location: index.php?route=control-panel');
        exit;
    }
}
?>
