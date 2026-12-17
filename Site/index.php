<?php
require_once __DIR__ . '/Objet/Compte.php';
require_once __DIR__ . '/Objet/Adresse.php';
require_once __DIR__ . '/Objet/Panier.php';
require_once __DIR__ . '/Objet/Items.php';
if (session_status() === PHP_SESSION_NONE) { session_start(); }

require 'Controleur/routeur.php';
$routeur = new Routeur();
$routeur->RouterRequete();
?>
