<?php
require_once __DIR__ . '/Objet/Compte.php';

if (session_status() === PHP_SESSION_NONE) { session_start(); }

require 'Controleur/routeur.php';
$routeur = new Routeur();
$routeur->RouterRequete();
?>