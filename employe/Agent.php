<?php

class Agent extends Employe{

    public function __construct($nom, $prenom, $salaire){
        $this->setNom($nom);
        $this->setPrenom($prenom);
        $this->setSalaire($salaire);
    }
   
    public function calculerSalaire(){
        return $this->getSalaire();
    }
    public function prendreConge(){
        return "L'agent " . $this->getNom() . " " . $this->getPrenom() . " prend 20 jours de congé.";
    }
}
?>