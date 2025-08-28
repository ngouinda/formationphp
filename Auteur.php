<?php
require 'Utilisateurs.php';


    class Auteur extends Utilisateurs {
        // Propriétés spécifiques à l'auteur
        private string $avis;
    
        
        
    // constructeur
    public function __construct($nom, $prenom, $email, $age, $avis) {
        // Initialisation des propriétés de l'utilisateur
        $this->setNom($nom);
        $this->setPrenom($prenom);
        $this->setEmail($email);
        $this->setAge($age);
        $this->setAvis($avis);
    }

    public function getAvis() {
        return $this->avis; 
    }
    public function setAvis($avis) {
        $this->avis = $avis;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Heritage</title>
</head>
<body>
    
    <h1>Exemple d'héritage</h1>
    <?php
    $auteur1 = new Auteur( "Dupont", "Jean", "du@gmail.com", 30, "C'est un bon livre.");
   
    ?>
    <h2>Détails de l'auteur</h2>
    <p>Nom: <?php echo $auteur1->getNom(); ?></p>
    <p>Prénom: <?php echo $auteur1->getPrenom(); ?></p>
    <p>Email: <?php echo $auteur1->getEmail(); ?></p>
    <p>Âge: <?php echo $auteur1->getAge(); ?></p>
    <p>Avis: <?php echo $auteur1->getAvis(); ?></p>
</body>
</html>