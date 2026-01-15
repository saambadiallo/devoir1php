<?php
    function addEtudiant($nom,$prenom,$email,$fil){
        global $connexion;
        $sql ="INSERT INTO etudiant(nom,prenom,email,filiere)
                values('$nom','$prenom','$email','$fil');";
        if(pg_query($connexion,$sql)){
            return true;
        }
        return false;
            
    }
    function getEtudiantById($id){
        global $connexion;
        $sql="SELECT * from etudiant where id =$id;";
        $etudiant=pg_query($connexion,$sql);
       
        return pg_fetch_all($etudiant)[0];
    }
    function deleteEtudiant($id){
        global $connexion;
        $etudiant = getEtudiantById($id);
        if($etudiant != null){
            $sql= "DELETE from etudiant where id =$id";
            pg_query($connexion,$sql);
        }
    }
    function editEtudiant($id,$nom,$prenom,$email,$fil){
        global $connexion;
        $etudiant = getEtudiantById($id);
        if($etudiant != null){
            $sql = "UPDATE etudiant
                    set nom = '$nom', prenom = '$prenom', email ='$email', filiere ='$fil' 
                    where id =$id;";
            pg_query($connexion,$sql);
        }
    }
    function getAll(){
        global $connexion;
        $sql= "SELECT * from etudiant";
        $etudiants = pg_query($connexion,$sql);
        return pg_fetch_all($etudiants);
    }
