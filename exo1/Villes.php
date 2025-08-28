<?php
    class Villes{
        private string $nom;
        private string $departmemnt;
        private string $region;
        private int $population;

        // Constructeur
        public function __construct($nom, $departmemnt, $region, $population) {
            $this->setNom($nom);
            $this->setDepartmemnt($departmemnt);
            $this->setRegion($region);
            $this->setPopulation($population);
        }
        // Getter et Setter pour le nom
        public function getNom() {
            return $this->nom;
        }
        public function setNom($nom) {
            $this->nom = $nom;
        }
        // Getter et Setter pour le département
        public function getDepartmemnt() {
            return $this->departmemnt;
        }
        public function setDepartmemnt($departmemnt) {
            $this->departmemnt = $departmemnt;
        }
        // Getter et Setter pour la région
        public function getRegion() {
            return $this->region;
        }
        public function setRegion($region) {
            $this->region = $region;
        }
        // Getter et Setter pour la population
        public function getPopulation() {
            return $this->population;
        }
        public function setPopulation($population) {
            if ($population < 0) {
                throw new Exception("La population ne peut pas être négative.");
            }
            $this->population = $population;
        }
        // Méthode pour afficher les détails de la ville
        public function afficherDetails() {
            echo "Nom de la ville: " . $this->getNom() . "<br>";
            echo "Département: " . $this->getDepartmemnt() . "<br>";
            echo "Région: " . $this->getRegion() . "<br>";
            echo "Population: " . $this->getPopulation() . "<br>";
        }
    }
?>