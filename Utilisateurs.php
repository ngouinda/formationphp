<?php

class Utilisateurs {
    protected string $nom;
    protected string $prenom;
    protected string $email;
    protected int $age;

    // Constructeur 
    public function __construcr($nom, $prenom, $email, $age) {
        // Initialisation des propriétés de l'utilisateur
        
        $this->setNom($nom);
        $this->setPrenom($prenom);
        $this->setEmail($email);
        $this->setAge($age);

    }

    public function seConnecter(){
        // Code pour la connexion de l'utilisateur
        echo "L'utilisateur  s'est connecté.";
    }
    public function seDeconnecter(){
        // Code pour la déconnexion de l'utilisateur
        echo "L'utilisateur s'est déconnecté.";
    }
    // Getter et Setter pour le nom
    public function getNom() {
        return $this->nom;
    }
    public function setNom($nom) {
        $this->nom = $nom;
    }

    // Getter et Setter pour le prénom
    public function getPrenom(){
        return $this->prenom;
    }
    public function setPrenom($prenom){
        $this->prenom = $prenom;
    }
    // Getter et Setter pour l'email
    public function getEmail(){
        // Vérification de la validité de l'email
        if (!filter_var($this->email, FILTER_VALIDATE_EMAIL)) {
            throw new Exception("L'email n'est pas valide.");
        }
        return $this->email;
    }
    public function setemail($email){
        // Vérification de la validité de l'email
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new Exception("L'email n'est pas valide.");
        }
        $this->email = $email;
    }
    // Getter et Setter pour l'âge
    public function getAge(){
        return $this->age;
    }
    public function setAge($age){
        $this->age = $age;
    }   
    
    
    // public function getUserInfo() {
    //     return [
    //         'nom' => $this->nom,
    //         'prenom' => $this->prenom,
    //         'email' => $this->email,
    //         'age' => $this->age
    //     ];
    // }

    // public function setUserInfo($nom, $prenom, $email, $age) {
    //     $this->nom = $nom;
    //     $this->prenom = $prenom;
    //     $this->email = $email;
    //     $this->age = $age;
    // }
}


?> 