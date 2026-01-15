<?php
    require_once('../app/assets/bootstrap.php');
    require_once ('../app/controller/EtudiantController.php');
    require_once ('../app/model/EtudiantModel.php');
    require_once ('../app/bd.php');
    if(isset($_GET['action']) && !empty($_GET['action'])){
        if($_GET['action']== "addEtudiant"){
            pageAddEtudiant();
        }
        if($_GET['action'] == "insertEtudiant"){
            $nom =$_POST['nom'];
            $prenom = $_POST['prenom'];
            $email = $_POST['email'];
            $fil = $_POST['filiere'];
           // echo $nom," ",$prenom," ",$email," ",$fil;
            ajouterEtudiant($nom,$prenom,$email,$fil);
        }
        if($_GET['action'] == "updateEtudiant"){
            $id = $_POST['id'];
            $nom =$_POST['nom'];
            $prenom = $_POST['prenom'];
            $email = $_POST['email'];
            $fil = $_POST['filiere'];
            cUpdateEtudiant($id,$nom,$prenom,$email,$fil);
        }
        if(isset($_GET['id']) && !empty($_GET['id'])){
            if($_GET['action'] == "delete"){
                $id = $_GET['id'];
                cDeleteEtudiant($id);
            }
            else if($_GET['action'] == "edit"){
                $id = $_GET['id'];
                pageEditEtudiant($id);
            }
        }
    }
    else listeEtudiant();