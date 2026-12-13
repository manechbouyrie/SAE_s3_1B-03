<?php
require_once __DIR__ . '/Objet/Compte.php';
require_once __DIR__ . '/Objet/Adresse.php';
require_once __DIR__ . '/Objet/Panier.php';
require_once __DIR__ . '/Objet/Items.php';
if (session_status() === PHP_SESSION_NONE) { session_start(); }

if (!empty($_SESSION['changes_ok'])){
    echo'<p class="changes-ok" role="alert">'.htmlspecialchars($_SESSION['changes_ok'], ENT_QUOTES, 'UTF-8').'</p>';
    $_SESSION['changes_ok'] = null;
}

if (!empty($_SESSION['changes_error'])){
                echo'<p class="changes-error" role="alert">'.htmlspecialchars($_SESSION['changes_error'], ENT_QUOTES, 'UTF-8').'</p>';
                $_SESSION['changes_error'] = null;
}

require 'Controleur/routeur.php';
$routeur = new Routeur();
$routeur->RouterRequete();
?>
