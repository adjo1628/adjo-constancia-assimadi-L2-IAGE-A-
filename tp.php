<?php
class personne implements Affichable {
    private $id;
    private $nom;
    private $email;

    public function __construct($id, $nom, $email) {
        $this->id = $id;
        $this->nom = $nom;
        $this->email = $email;
    }

    public function setId($id) {
        $this->id = $id;
    }

    public function setNom($nom) {
        $this->nom = $nom;
    }

    public function setEmail($email) {
        $this->email = $email;
    }

    public function getId() {
        return $this->id;
    }

    public function getNom() {
        return $this->nom;
    }

    public function getEmail() {
        return $this->email;
    }

    public function afficherInfos() {
        echo "l'ID: " . $this->id . "<br>";
        echo "Le nom: " . $this->nom . "<br>";
        echo "L'Email: " . $this->email . "<br>";
    }
}


abstract class Utilisateur extends personne implements Authentifiable, Affichable {
   private $login;
   private $motDePasse;
    private static $nombreUtilisateurs = 0;
    public function __construct($id, $nom, $email) {
         parent::__construct($id, $nom, $email);
         self::$nombreUtilisateurs++;
    }
    public function seConnecter() {
       echo "connexion réussie avec le login: " . $this->login . "<br>";
   }

   abstract public function afficherRole();
   public function afficherNombre () {
       echo "Nombre total d'utilisateurs: " . self::$nombreUtilisateurs . "<br>";
   }


}


class client extends Utilisateur {
    private $typeClient;
    const TAUX_SIMPLE = 0.05;
     const TAUX_PREMIUM = 0.15;
    public function __construct($id, $nom, $email, $typeClient) {
        parent::__construct($id, $nom, $email);
        $this->typeClient = $typeClient;
    }
    public function calculerReduction($montant) {
        if ($this->typeClient == "premium") {
            return $montant * self::TAUX_PREMIUM;
        } else {
            return $montant * self::TAUX_SIMPLE;
        }
    }

    public function afficherInfos() {
        parent::afficherInfos();
        echo "Type de client: " . $this->typeClient . "<br>";
    }

    public function afficherRole() {
        echo "L'utilisateur est de type: client <br>";
    }
    public function afficher() {
        echo "type utilisateur: client <br>";

    }
}

class employe extends Utilisateur {
    private $salaire;
    public function __construct($id, $nom, $email, $salaire) {
        parent::__construct($id, $nom, $email);
        $this->salaire = $salaire;
    }
    public function calculerSalaireAnnuel() {
        return $this->salaire * 12;
    }
    public function afficherRole() {
        echo "L'utilisateur est de type: employé <br>";
    }
}
class administrateur extends Utilisateur {
   
    public function supprimerutilisateur () {
        echo "L'utilisateur a été supprimé.";
    }

    public function afficherRole() {
        echo "L'utilisateur est de type: administrateur <br>";
    }
}

interface  Authentifiable {
    public function seConnecter();
}

interface Affichable {
    public function afficher();
}


function afficherUtilisateur(affichable $u) {
    $u->afficher();
}



$client1 = new client(1, "erkan", "erkan@gmail.com", "premium");
$employe1 = new employe(2, "dicle", "dicle@gmail.com", 3000);
afficherUtilisateur($client1);
afficherUtilisateur($employe1); 

$client = new Client("premium");
$client->afficherInfos();
$client->seConnecter();
echo "Réduction pour un montant de 100: " . $client->calculerReduction(100) . "<br>";
$employe = new Employe("employe", "password");
$employe->afficherInfos();
$employe->seConnecter();
echo "Salaire annuel: " . $employe->calculerSalaireAnnuel() . "<br>";
$admin = new Administrateur("admin", "password");
$admin->afficherInfos();
$admin->seConnecter();
$admin->supprimerUtilisateur();



