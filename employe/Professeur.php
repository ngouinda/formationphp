<?php

require_once 'Personnel.php';
require_once 'FonctionnaireInterface.php';

class Professeur implements Personnel, FonctionnaireInterface {
    private $nom;
    private $anciennete;
    private $indice;

    public function __construct($nom, $anciennete, $indice){
        $this->setNom($nom);
        $this->setAnciennete($anciennete);
        $this->setIndice($indice);
    }

    public function getNom(){
        return $this->nom;
    }
    public function setNom($nom){
        $this->nom = $nom;
    }

    public function getAnciennete(){
        return $this->anciennete;
    }
    public function setAnciennete($anciennete){
        $this->nom = $anciennete;
    }

    public function getIndice(){
        return $this->indice;
    }
    public function setIndice($indice){
        $this->indice = $indice;
    }

    public function calculerSalaire(){
        $base = 1500; 
        $salaire = $base + ($this->indice * 100) + ($this->anciennete * 50);
        return $salaire;
    }
    public function passerExamen(){
        return "Le professeur " . $this->getNom() . "daoit passer ces examens dans 3O jours.";
    }
    
}

?>