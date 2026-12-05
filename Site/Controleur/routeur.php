<?php
require_once 'Controleur/ControleurHome.php';
require_once 'Controleur/ControleurCatalogue.php';
require_once 'Controleur/ControleurInitiation.php';
require_once 'Controleur/ControleurCompetition.php';
require_once 'Controleur/ControleurAccessoire.php';
require_once 'Controleur/ControleurConnexion.php';
require_once 'Controleur/ControleurPageNavigation.php';
require_once 'Controleur/ControleurCompte.php';
Class Routeur {
public function RouterRequete() {


if (!empty($_GET['route'])) {
switch ($_GET['route']) {
case 'catalogue' : $ctrlCata = new ControleurCatalogue();$ctrlCata->read();
break;
case 'initiation' : $ctrlInit = new ControleurInitiation();$ctrlInit->read();
break;
case 'competition' : $ctrlCompetition = new ControleurCompetition();$ctrlCompetition->read();
break;
case 'accessoire' : $ctrlAccessoire = new ControleurAccessoire();$ctrlAccessoire->read();
break;
case 'connexion' : $ctrlConn = new ControleurConnexion();$ctrlConn->read();
break;
case 'do-login' : $ctrlConn = new ControleurConnexion();$ctrlConn->login();
break;
case 'deconnexion' : $ctrlConn = new ControleurConnexion();$ctrlConn->deconnexion();
break;
case 'home' : $ctrlHome = new ControleurHome();$ctrlHome->read();
break;
case 'inscription' : $ctrlConn = new ControleurConnexion();$ctrlConn->Inscription();
break;
case 'do-inscription' : $ctrlConn = new ControleurConnexion();$ctrlConn->doInscription();
break;
case 'compte' : $ctrlCompte = new ControleurCompte(); $ctrlCompte->read();
break;
case 'do-modif-compte' : $ctrlCompte = new ControleurCompte(); $ctrlCompte->do_ModifCompte();
break;
case 'do-modif-mdp' : $ctrlCompte = new ControleurCompte(); $ctrlCompte->do_ModifMdp();
break;
case 'do-modif-adresse' : $ctrlCompte = new ControleurCompte(); $ctrlCompte->do_ModifAdresse();
break;
case 'recherche' :
case 'panier' :
case 'commandes' : $ctrlPage = new ControleurPageNavigation();$ctrlPage->read($_GET['route']);
break;
case 'do-suppression-compte' : $ctrlCompte = new ControleurCompte(); $ctrlCompte->do_SuppressionCompte();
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