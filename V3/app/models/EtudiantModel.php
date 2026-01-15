<?php
    class EtudiantModel{
        private $connexion;
        public function __construct($connexion) {
            $this->connexion = $connexion;
        }
       
        function addEtudiant($nom,$prenom,$email,$fil){
            global $entityManager;
            $etudiant = new Etudiant();
            $etudiant->nom = $nom;
            $etudiant->prenom = $prenom;
            $etudiant->email = $email;
            $etudiant->filiere = $filiere;

            $entityManager->persist($etudiant);  //insert
            $entityManager->flush(); //persister*/
            
        }
        public function getEtudiantById($id){
            global  $entityManager;
            $etudiant = $entityManager->find('Etudiant',$id);
            return $etudiant;
        } 
        function deleteEtudiant($id){
            global $entityManager;
            $etudiant = getEtudiantById($id);
            if($etudiant){
                $entityManager->remove($etudiant);
                $entitymanager->flush();
            }
        }

        function editEtudiant($id,$nom,$prenom,$email,$fil){
            global $entityManager;
            $etudiant = getEtudiantById($id);
            if($etudiant){
                $etudiant->nom = $nom;
                $etudiant->prenom = $prenom;
                $etudiant->email = $email;
                $etudiant->filiere = $filiere; 

                $entityManager->flush();
            }
        }
        function getAll(){
            $sql= "SELECT * from etudiant order by id";

            $etudiants = $this->connexion->prepare($sql);
            $etudiants->execute();
            return $etudiants->fetchAll();
        }

        function getAll(){
            global $entityManager;
            $etudiants =getRepository(Etudiant::class)->findAll();
            return $etudiants;
        }

        
    }
