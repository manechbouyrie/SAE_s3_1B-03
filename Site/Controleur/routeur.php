<?php
require_once 'Controleur/ControleurHome.php';
require_once 'Controleur/ControleurCatalogue.php';
require_once 'Controleur/ControleurInitiation.php';
require_once 'Controleur/ControleurCompetition.php';
require_once 'Controleur/ControleurAccessoire.php';
require_once 'Controleur/ControleurConnexion.php';
require_once 'Controleur/ControleurConnexionAdmin.php';
require_once 'Controleur/ControleurPageNavigation.php';
require_once 'Controleur/ControleurCompte.php';
require_once 'Controleur/ControleurPanier.php';
require_once 'Controleur/ControleurCommande.php';
require_once 'Controleur/ControleurLivraison.php';
require_once 'Controleur/ControleurModePaiment.php';
require_once 'Controleur/ControleurControlPanel.php';
require_once 'Controleur/ControleurHistorique.php';
Class Routeur {
public function RouterRequete() {
if(isset($_SESSION['acces']) && $_SESSION['acces'] == 'yes'){
    $session = True;
}
else{
    $session = False;
}

if (!empty($_GET['route'])) {

switch ($_GET['route']) {
case 'catalogue' : $ctrlCata = new ControleurCatalogue();$ctrlCata->read();
break;
case 'recherche' : $ctrlCata = new ControleurCatalogue();$ctrlCata->readRecherche();
break;
case 'produit' : $ctrlCata = new ControleurCatalogue();$ctrlCata->readProduit();
break;
case 'initiation' : $ctrlInit = new ControleurInitiation();$ctrlInit->read();
break;
case 'competition' : $ctrlCompetition = new ControleurCompetition();$ctrlCompetition->read();
break;
case 'accessoire' : header('Location: index.php?route=catalogue&categorie=accessoires'); exit;
break;
case 'connexion' : $ctrlConn = new ControleurConnexion();$ctrlConn->read();
break;
case 'do-login' : $ctrlConn = new ControleurConnexion();$ctrlConn->login();
break;
case 'deconnexion' : if ($session) {
    $ctrlConn = new ControleurConnexion();$ctrlConn->deconnexion();
}
else {
    header('Location: index.php?route=home');
    exit;
}
break;
case 'home' : $ctrlHome = new ControleurHome();$ctrlHome->read();
break;
case 'inscription' : $ctrlConn = new ControleurConnexion();$ctrlConn->Inscription();
break;
case 'do-inscription' : $ctrlConn = new ControleurConnexion();$ctrlConn->doInscription();
break;
case 'compte' : if ($session) {
    $ctrlCompte = new ControleurCompte(); $ctrlCompte->read();
}
else {
    header('Location: index.php?route=connexion');
    exit;
}
break;
case 'do-modif-compte' : if ($session) {
    $ctrlCompte = new ControleurCompte(); $ctrlCompte->do_ModifCompte();
}
else {
    header('Location: index.php?route=home');
    exit;
}
break;
case 'do-modif-mdp' : if ($session) {
    $ctrlCompte = new ControleurCompte(); $ctrlCompte->do_ModifMdp();
}
else {
    header('Location: index.php?route=home');
    exit;
}
break;
case 'do-modif-adresse' : if ($session) {
    $ctrlCompte = new ControleurCompte(); $ctrlCompte->do_ModifAdresse();
}
else {
    header('Location: index.php?route=home');
    exit;
}
break;
case 'panier' :
    $ctrlPanier = new ControleurPanier(); $ctrlPanier->read();
break;
case 'do-suppression-compte' : if ($session) {
    $ctrlCompte = new ControleurCompte(); $ctrlCompte->do_SuppressionCompte();
}
else {
    header('Location: index.php?route=home');
    exit;
}
break;
case 'do-modifier-quantite-panier' : if ($session) {
    $ctrlPanier = new ControleurPanier(); $ctrlPanier->do_ModifierQuantite();
}
else {
    $ctrlPanier = new ControleurPanier(); $ctrlPanier->do_ModifierQuantiteNotConnected();
}
break;
case 'do-supprimer-panier' : if ($session) {
    $ctrlPanier = new ControleurPanier(); $ctrlPanier->do_SupprimerArticle();
}
else {
    $ctrlPanier = new ControleurPanier(); $ctrlPanier->do_SupprimerArticleNotConnected();
}
break;
case 'do-ajouter-panier' : if ($session) {
    $ctrlPanier = new ControleurPanier(); $ctrlPanier->do_Ajouter();
}
else {
    $ctrlPanier = new ControleurPanier(); $ctrlPanier->do_AjouterNotConnected();
}
break;
case 'do-vider-panier' : if ($session) {
    $ctrlPanier = new ControleurPanier(); $ctrlPanier->do_ViderPanier();
}
else {
    $ctrlPanier = new ControleurPanier(); $ctrlPanier->do_ViderPanierNotConnected();
}
break;
case 'commandes' : if ($session) {
    $ctrlHistorique = new ControleurHistorique(); $ctrlHistorique->read();
}
else {
    header('Location: index.php?route=connexion');
    exit;
}
break;
case 'commander' : if ($session) {
    $ctrlCommande = new ControleurCommande(); $ctrlCommande->read();
}
else {
    header('Location: index.php?route=connexion');
    exit;
}
break;
case 'do-valider-commande' : if ($session) {
    $ctrlCommande = new ControleurCommande(); $ctrlCommande->do_ValiderCommande();
}
else {
    header('Location: index.php?route=connexion');
    exit;
}
break;
case 'confirmation-commande' : if ($session) {
    $ctrlLivraison = new ControleurLivraison(); $ctrlLivraison->read();
}
else {
    header('Location: index.php?route=connexion');
    exit;
}
break;
case 'do-livraison' : if ($session) {
    $ctrlLivraison = new ControleurLivraison(); $ctrlLivraison->do_livraison();
}
else {
    header('Location: index.php?route=connexion');
    exit;
}
break;
case 'modePaiment' : if ($session) {
    $ctrlModePaiment = new ControleurModePaiment(); $ctrlModePaiment->read();
}
else {
    header('Location: index.php?route=connexion');
    exit;
}
break;
case 'do-paiement' : if ($session) {
    $ctrlModePaiment = new ControleurModePaiment(); $ctrlModePaiment->do_Paiment();
}
else {
    header('Location: index.php?route=connexion');
    exit;
}
break;
case 'paiement' : if ($session) {
    $ctrlModePaiment = new ControleurModePaiment(); $ctrlModePaiment->traiterPaiement();
}
else {
    header('Location: index.php?route=connexion');
    exit;
}
break;
case 'connexion-admin' : if ($session) {
    $ctrlConnexionAdmin = new ControleurConnexionAdmin(); $ctrlConnexionAdmin->read();
}
else {
    header('Location: index.php?route=home');
    exit;
}
break;
case 'do-login-admin' : if ($session) {
    $ctrlConnexionAdmin = new ControleurConnexionAdmin(); $ctrlConnexionAdmin->login();
}
else {
    header('Location: index.php?route=home');
    exit;
}
break;
case 'control-panel' : if ($session && isset($_SESSION['admin']) && $_SESSION['admin']=='yes') {
    $ctrlControlPanel = new ControleurControlPanel(); $ctrlControlPanel->read();
}
else {
    header('Location: index.php?route=home');
    exit;
}
break;
case 'ajouter_produit' : if ($session && isset($_SESSION['admin']) && $_SESSION['admin']=='yes') {
    $ctrlControlPanel = new ControleurControlPanel(); $ctrlControlPanel->ajouter_produit();
}
else {
    header('Location: index.php?route=home');
    exit;
}
break;
case 'ajouter_categorie' : if ($session && isset($_SESSION['admin']) && $_SESSION['admin']=='yes') {
    $ctrlControlPanel = new ControleurControlPanel(); $ctrlControlPanel->ajouter_categorie();
}
else {
    header('Location: index.php?route=home');
    exit;
}
break;
case 'creer_regroupement' : if ($session && isset($_SESSION['admin']) && $_SESSION['admin']=='yes') {
    $ctrlControlPanel = new ControleurControlPanel(); $ctrlControlPanel->creer_regroupement();
}
else {
    header('Location: index.php?route=home');
    exit;
}
break;
case 'lier_produit_regroupement' : if ($session && isset($_SESSION['admin']) && $_SESSION['admin']=='yes') {
    $ctrlControlPanel = new ControleurControlPanel(); $ctrlControlPanel->lier_produit_regroupement();
}
else {
    header('Location: index.php?route=home');
    exit;
}
break;
case 'ajouter_composition' : if ($session && isset($_SESSION['admin']) && $_SESSION['admin']=='yes') {
    $ctrlControlPanel = new ControleurControlPanel(); $ctrlControlPanel->ajouter_composition();
}
else {
    header('Location: index.php?route=home');
    exit;
}
break;
case 'lier_produits_apparentes' : if ($session && isset($_SESSION['admin']) && $_SESSION['admin']=='yes') {
    $ctrlControlPanel = new ControleurControlPanel(); $ctrlControlPanel->lier_produits_apparentes();
}
else {
    header('Location: index.php?route=home');
    exit;
}
break;
case 'supprimer_utilisateur' : if ($session && isset($_SESSION['admin']) && $_SESSION['admin']=='yes') {
    $ctrlControlPanel = new ControleurControlPanel(); $ctrlControlPanel->supprimer_utilisateur();
}
else {
    header('Location: index.php?route=home');
    exit;
}
break;
default : $ctrlHome = new ControleurHome();$ctrlHome->read();
}
}
else {
$ctrlHome = new ControleurHome();
$ctrlHome->read();
}
}
}
?>