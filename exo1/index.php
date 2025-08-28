<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EXO 1</title>
</head>
<body>
    <?php
    include 'Villes.php';
    ?>
    <h2>Villes</h2>
        <?php
        // Création d'une nouvelle ville
        $ville1 = new Villes("Paris", "75", "Île-de-France", 2148000);
        $ville2 = new Villes("Lyon", "69", "Auvergne-Rhône-Alpes", 515695);

        // Affichage des détails de la ville 1
        echo "<h3>Détails de la ville 1</h3>";
        $ville1->afficherDetails();
        ?>
</body>
</html>