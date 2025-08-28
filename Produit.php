<?php 
    class Produit{
        private string $reference;
        private string $name;
        private int $price;

        // public static $remise = 20; 
         private static $remise = 20; 
    
        // constantes
        private $note;

        const NREF_BASSE = 10;
        const NREF_HAUTE = 30;

    // Constructeur
    public function __construct($reference, $name, $price) {
        $this->setReference($reference);
        $this->setName($name);
        $this->setPrice($price);
    }



    public static function getRemise() {
        return self::$remise;
    }
    public static function setRemise($remise) {
        self::$remise = $remise;
    }
    // Méthode pour appliquer une remise
    public function appliquerRemise() {
        $this->price -= self::$remise;
    }

    // Getter et Setter pour la note
    public function getNote() {
        return $this->note;
    }       
    public function setNote($note) {
        
        $this->note = $note;
    }
    
    // Méthode pour vérifier si la référence est basse ou haute
    public function degreImplication() {
        if ($this->reference < self::NREF_BASSE) {
            return "Référence basse";
        } elseif ($this->reference > self::NREF_HAUTE) {
            return "Référence haute";
        } else {
            return "Référence moyenne";
        }
    }

    // Getter et Setter pour la référence
    public function getReference() {
        return $this->reference;
    }
    public function setReference($reference) {
        $this->reference = $reference;
    }
    // Getter et Setter pour le nom
    public function getName() {
        return $this->name;
    }
    public function setName($name) {
        $this->name = $name;
    }
    // Getter et Setter pour le prix
    public function getPrice() {
        return $this->price;
    }
    public function setPrice($price) {
        if ($price < 0) {
            throw new Exception("Le prix ne peut pas être négatif.");
        }
        $this->price = $price;
    }

}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produits</title>
</head>
<body>
   <?php $produit1 = new Produit("P001", "Produit A", 150);
    $produit1->appliquerRemise();    
   ?>
    <h3>Produit</h3>
    <p>Référence: <?php echo $produit1->getReference(); ?></p>
    <p>Nom: <?php echo $produit1->getName(); ?></p>
    <p>Prix: <?php echo $produit1->getPrice(); ?> €</p>
    <p>Remise: <?php echo Produit::getRemise(); ?> €</p>
</body>
</html>