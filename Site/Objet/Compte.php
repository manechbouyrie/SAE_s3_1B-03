<?php

class Compte {
    private $Id;
    private $Nom;
    private $Prenom;
    private $Email;
    private $numeroTelephone;
    private $PtsFidelite;

    // Constructeur
    public function __construct($Id, $nom, $prenom, $email, $numeroTelephone, $PtsFidelite) {
        $this->Id = $Id;
        $this->nom = $nom;
        $this->Prenom = $prenom;
        $this->Email = $email;
        $this->numeroTelephone = $numeroTelephone;
        $this->PtsFidelite = $PtsFidelite;
    }

    // Getters
    public function getId() { return $this->Id; }
    public function getNom() { return $this->nom; }
    public function getPrenom() { return $this->Prenom; }
    public function getEmail() { return $this->Email; }
    public function getNumeroTelephone() { return $this->numeroTelephone; }
    public function getPtsFidelite() { return $this->PtsFidelite; }
}

?>