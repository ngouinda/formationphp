<?php
    class Person {
        private string $name;
        private int $age;

        // Constructeur
        public function __construct($name, $age) {
            $this->setName($name);
            $this->setAge($age);
        }


        // Getter et Setter pour le nom
        public function getName() {
            return $this->name;
        }
        public function setName($name) {
            $this->name = $name; 
        }

        // Getter et Setter pour l'âge
        public function getAge() {
            return $this->age;
        }
        public function setAge($age) {
            if ($age < 0) {
                throw new Exception("L'âge ne peut pas être négatif.");
            }
            $this->age = $age;
        }

        // Méthode pour afficher les détails de la personne
        public function afficherDetails() {
            echo "Nom: " . $this->getName() . "<br>";
            echo "Âge: " . $this->getAge() . "<br>";
        }

    }
?>
