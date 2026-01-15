<?php
    class Model{
        private $connexion;
        public function __construct($connexion) {
            $this->connexion = $connexion->getConnexion();
        }
        function addEtudiant($nom,$prenom,$email,$fil){
           try {
                 $sql ="INSERT INTO etudiant(nom,prenom,email,filiere)
                    values(?,?,?,?);";
                $resultat = $this->connexion->prepare($sql);
                $resultat->execute([$nom,$prenom,$email,$fi]);
                return true;
                } catch (PDOException $e) {
                echo "Ajout non reussi: ".$e->getMessage();
                return false;
           }
                
        }
        public function getEtudiantById($id){
            $sql="SELECT * from etudiant where id = ?;";
            $etudiant=$this->connexion->prepare($sql);
            $etudiant->execute([$id]);
            return $etudiant->fetch();
        }
        function deleteEtudiant($id){
            $etudiant =$this->getEtudiantById($id);
            if($etudiant != null){
                $sql= "DELETE from etudiant where id =?";
                $etudiant =$this->connexion->prepare($sql);
                $etudiant->execute([$id]);
            }
        }
        function editEtudiant($id,$nom,$prenom,$email,$fil){
            $etudiant = $this->getEtudiantById($id);
            if($etudiant != null){
                $sql = "UPDATE etudiant
                        set nom = ?, prenom = ?, email = ?, filiere = ? 
                        where id = ?;";
                $resultat = $this->connexion->prepare($sql);
                $resultat->execute([$nom,$prenom,$email,$fil,$id]);
            }
        }
        function getAll(){
            $sql= "SELECT * from etudiant order by id";

            $etudiants = $this->connexion->prepare($sql);
            $etudiants->execute();
            return $etudiants->fetchAll();
        }
    }
