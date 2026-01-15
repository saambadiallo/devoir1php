<?php
    function listeEtudiant(){
        //global $connexion;
        $etudiants = getAll();
        require_once ('../app/view/etudiant/show.php');
    }
    function pageAddEtudiant(){
        require_once ('../app/view/etudiant/add.php');
    }
    function ajouterEtudiant($nom,$prenom,$email,$fil){
        addEtudiant($nom,$prenom,$email,$fil);
        header("location:index.php");
        }
        
    function cDeleteEtudiant($id){
        deleteEtudiant($id);
        header("location:index.php");
    }

    function pageEditEtudiant($id){
        $etudiant = getEtudiantById($id);
        require_once ('../app/view/etudiant/edit.php');
    }
    function cUpdateEtudiant($id,$nom,$prenom,$email,$fil){
        editEtudiant($id,$nom,$prenom,$email,$fil);
        header("location:index.php");
    }