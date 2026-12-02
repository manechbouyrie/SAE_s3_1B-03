<?php
require_once 'Controleur/ControleurHome.php';
require_once 'Controleur/ControleurCatalogue.php';
require_once 'Controleur/ControleurInitiation.php';
require_once 'Controleur/ControleurConnexion.php';
Class Routeur {
public function RouterRequete() {


if (!empty($_GET['route'])) {
switch ($_GET['route']) {
case 'catalogue' : $ctrlCata = new ControleurCatalogue();$ctrlCata->read();
break;
case 'initiation' : $ctrlInit = new ControleurInitiation();$ctrlInit->read();
break;
case 'connexion' : $ctrlConn = new ControleurConnexion();$ctrlConn->read();
break;
case 'do-login' : $ctrlConn = new ControleurConnexion();$ctrlConn->login();
break;
case 'deconnexion' : $ctrlConn = new ControleurConnexion();$ctrlConn->deconnexion();
break;
case 'home' : $ctrlHome = new ControleurHome();$ctrlHome->read();
break;
}
}
else {
$ctrlHome = new ControleurHome();
$ctrlHome->read();
}
}
}
?>