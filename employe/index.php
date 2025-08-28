<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employes</title>
</head>
<body>
    <?php
    require 'Employe.php';
    require 'Agent.php';
    require 'Professeur.php';
    
    ?>
    <h1>Liste des Employés</h1>
    <?php
        $agent1 = new Agent("Dupont", "Jean", 2000);
        $agent2 = new Agent("Martin", "Claire", 2200);

        $employes = [$agent1, $agent2];

        foreach($employes as $employe){
            echo "<h2>" . $employe->getNom() . " " . $employe->getPrenom() . "</h2>";
            echo "<p>Salaire: " . $employe->calculerSalaire() . " EUR</p>";
            echo "<p>" . $employe->prendreConge() . "</p>";
            echo "<hr>";
        }
    ?>
    <h1>Professeurs</h1>
    <?php 
        $professeur1 = new Professeur("Durand", 45, 9);
    ?>
    <p>
        Le professeur <?php echo $professeur1->getNom(); ?> avec une ancienneté de <?php echo $professeur1->getAnciennete(); ?> ans et un indice de <?php echo $professeur1->getIndice(); ?> ans et a  un salaire de <?php echo $professeur1->calculerSalaire(); ?> EUR.
    </p>

    <p>
        <?php echo $professeur1->passerExamen(); ?>
    </p>
</body>
</html>