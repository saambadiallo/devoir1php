<?php
 class Bd 
{
    private $serveur = "localhost";
    private $port = "5432";
    private $user="postgres";
    private $pwd = "passer";
    private $dbname= "bddevoir1";
    //private $connexion = pg_connect("host=$serveur port = $port dbname = $dbname user = $user password = $pwd");
   /* public function __construct() {
        getConnexion();
    }*/

    public function getConnexion(){
        $connexion;
        try {
            $connexion = new PDO("pgsql:host=$this->serveur;port=$this->port;dbname=$this->dbname;", $this->user, $this->pwd);
            // set the PDO error mode to exception
            $connexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $e) {
            echo "Connection failed: " . $e->getMessage();
        }
        return $connexion;
    }
}

    
    