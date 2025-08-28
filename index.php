<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP</title>
</head>
<body>
    <a href="exo1/index.php">Exo 1</a>
    <a href="exo2/index.php">Exo 2</a>
    <a href="exo3/vehicule.php">Exo 3</a>
    <a href="Produit.php">Produit</a>
    <h1>Bienvenue sur la page des utilisateurs</h1>

<?php
include 'Utilisateurs.php';


// Création d'un nouvel utilisateur
// $membre1 = new Utilisateurs();
// $membre1->setUserInfo("Dupont", "Jean", "jeanDup@gmail.", 30);
$membre1 = new Utilisateurs();
$membre1->setNom("Dupont");
$membre1->setPrenom("Jean");
$membre1->setEmail("dupontjean@gmail.com");
$membre1->setAge(30);

$membre2 = new Utilisateurs();
$membre2->setNom("Martin");
$membre2->setPrenom("Marie");
$membre2->setEmail("martinmarie@gmail.com");
$membre2->setAge(25);
?>

<h2>Détails de l'utilisateur</h2>
<p>Nom: <?php echo $membre1->getNom(); ?></p>
<p>Prénom: <?php echo $membre1->getPrenom(); ?></p>
<p>Email: <?php echo $membre1->getEmail(); ?></p>
<p>Âge: <?php echo $membre1->getAge(); ?></p>

<h2>Conctructeur// détail menbre 2</h2>
<p>Son Nom: <?php echo $membre2->getNom(); ?> </p>
<p>Son Prénom: <?php echo $membre2->getPrenom(); ?> </p>
<p>Son Email: <?php echo $membre2->getEmail(); ?> </p>
<p>Son Âge: <?php echo $membre2->getAge(); ?> </p>



</body>
</html>