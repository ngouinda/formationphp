<?php

    class Vehicule{
        private string $marque; 
        private string $modele;
        private int $annee;
        private string $prix;

        // Constructeur
        public function __construct($marque, $modele, $annee, $prix) {
            $this->setMarque($marque);
            $this->setModele($modele);
            $this->setAnnee($annee);
            $this->setPrix($prix);
        }
        // Getter et Setter pour la marque
        public function getMarque() {
            return $this->marque;
        }
        public function setMarque($marque) {
            $this->marque = $marque;
        }
        // Getter et Setter pour le modèle
        public function getModele() {
            return $this->modele;
        }
        public function setModele($modele) {
            $this->modele = $modele;
        }

        // Getter et Setter pour l'année
        public function getAnnee() {
            return $this->annee;
        }
        public function setAnnee($annee) {
            if ($annee < 1886 || $annee > date("Y")) { // 1886 est l'année de la première voiture
                throw new Exception("L'année n'est pas valide.");
            }
            $this->annee = $annee;
        }
        // Getter et Setter pour le prix
        public function getPrix() {
            return $this->prix;
        }
        public function setPrix($prix) {
            if ($prix < 0) {
                throw new Exception("Le prix ne peut pas être négatif.");
            }
            $this->prix = $prix;
        }

        // Méthode pour afficher les détails du véhicule
        public function afficherDetails() {
            echo "Marque: " . $this->getMarque() . "<br>";
            echo "Modèle: " . $this->getModele() . "<br>";
            echo "Année: " . $this->getAnnee() . "<br>";
            echo "Prix: " . $this->getPrix() . "<br>";
        }
        
    }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EXO3</title>
</head>
<body>
    <?php
   

    // Création d'un nouveau véhicule
    $vehicule1 = new vehicule("Toyota", "Corolla", 2020, 20000);
    $vehicule2 = new vehicule("Ford", "Mustang", 2019, 30000);

    // Affichage des détails du véhicule 1
    echo "<h3>Détails du véhicule 1</h3>";
    $vehicule1->afficherDetails();
    $vehicule1->setAnnee(2021); // Mise à jour de l'année
    echo "</br>";
    $vehicule1->afficherDetails();
    
    // Affichage des détails du véhicule 2
    echo "<h3>Détails du véhicule 2</h3>";
    $vehicule2->afficherDetails();
    ?>
</body>
</html>