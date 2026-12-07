<?php

class Adresse {
    private $Id;
    private $Adresse;
    private $CodePostal;
    private $Ville;
    private $Pays;

    // Constructeur
    public function __construct($Id, $adresse, $codePostal, $ville, $pays) {
        $this->Id = $Id;
        $this->Adresse = $adresse;
        $this->CodePostal = $codePostal;
        $this->Ville = $ville;
        $this->Pays = $pays;
    }

    // Getters
    public function getId() { return $this->Id; }
    public function getAdresse() { return $this->Adresse; }
    public function getCodePostal() { return $this->CodePostal; }
    public function getVille() { return $this->Ville; }
    public function getPays() { return $this->Pays; }
}