<?php
    class Controller{

        private $model;
        public function __construct($model) {
            $this->model = $model;
        }
        function listeEtudiant(){
            //global $connexion;
            $etudiants = $this->model->getAll();
            require_once ('../app/view/etudiant/show.php');
        }
        function pageAddEtudiant(){
            require_once ('../app/view/etudiant/add.php');
        }
        function ajouterEtudiant($nom,$prenom,$email,$fil){
            $this->model->addEtudiant($nom,$prenom,$email,$fil);
            header("location:index.php");
            }
            
        function cDeleteEtudiant($id){
            $this->model->deleteEtudiant($id);
            header("location:index.php");
        }
    
        function pageEditEtudiant($id){
            $etudiant = $this->model->getEtudiantById($id);
            require_once ('../app/view/etudiant/edit.php');
        }
        function cUpdateEtudiant($id,$nom,$prenom,$email,$fil){
            $this->model->editEtudiant($id,$nom,$prenom,$email,$fil);
            header("location:index.php");
        }

    }