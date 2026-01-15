<?php
    require_once('../app/assets/bootstrap.php');
    require_once ('../app/controller/EtudiantController.php');
    require_once ('../app/model/EtudiantModel.php');
    require_once ('../app/Etudiant.php');
    require_once ('..bootstrap.php');
    $model = new EtudiantModel($entityManager);
    $controller = new Controller($model);
    if(isset($_GET['action']) && !empty($_GET['action'])){
        if($_GET['action']== "addEtudiant"){
            $controller->pageAddEtudiant();
        }
        if($_GET['action'] == "insertEtudiant"){
            $nom =$_POST['nom'];
            $prenom = $_POST['prenom'];
            $email = $_POST['email'];
            $fil = $_POST['filiere'];
           // echo $nom," ",$prenom," ",$email," ",$fil;
            $controller->ajouterEtudiant($nom,$prenom,$email,$fil);
        }
        if($_GET['action'] == "updateEtudiant"){
            $id = $_POST['id'];
            $nom =$_POST['nom'];
            $prenom = $_POST['prenom'];
            $email = $_POST['email'];
            $fil = $_POST['filiere'];
            $controller->cUpdateEtudiant($id,$nom,$prenom,$email,$fil);
        }
        if(isset($_GET['id']) && !empty($_GET['id'])){
            if($_GET['action'] == "delete"){
                $id = $_GET['id'];
                $controller->cDeleteEtudiant($id);
            }
            else if($_GET['action'] == "edit"){
                $id = $_GET['id'];
                $controller->pageEditEtudiant($id);
            }
        }
    }
    else $controller->listeEtudiant();