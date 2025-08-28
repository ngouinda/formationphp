<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EXO2</title>
</head>
<body>
    <?php
    include 'Person.php';

    $person1 = new Person("Alice", 28);
    $person1->afficherDetails();
    $person1->setAge(30); // Mise à jour de l'âge
    $person1->afficherDetails();
    ?>
    <h2>Personnes</h2>


</body>
</html>