<?php
    abstract class Employe{
        protected $nom;
        protected $prenom;
        protected $salaire;

        //getters et setters
        public function getNom(){
            return $this->nom;
        }
        public function setNom($nom){
            $this->nom = $nom;
        }

        public function getPrenom(){
            return $this->prenom;
        }
        public function setPrenom($prenom){
            $this->prenom = $prenom;
        }

        public function getSalaire(){
            return $this->salaire;
        }
        public function setSalaire($salaire){
            $this->salaire = $salaire;
        }

        // Methodes

        abstract  function calculerSalaire();
        abstract  function prendreConge();

    }

?>