<div class="container">
    <form action="?action=updateEtudiant" method="post">
        <input type="nomber" name="id" value="<?= $etudiant['id'] ?>" hidden>
        <label for="nom"> Nom</label>
        <input type="text" name = "nom" value="<?= $etudiant['nom'] ?>"  class="form-control">
        <label for="prenom"> Prénom</label>
        <input type="text" name = "prenom" value="<?= $etudiant['prenom'] ?>"  class="form-control">
        <label for="email"> email</label>
        <input type="text" name = "email" value="<?= $etudiant['email'] ?>" class="form-control">
        <label for="filiere"> Fillière</label>
        <input type="text" name = "filiere" value="<?= $etudiant['filiere'] ?>"  class="form-control">
        <button type="submit" class="btn btn-primary">Soumettre</button>

    </form>
</div>