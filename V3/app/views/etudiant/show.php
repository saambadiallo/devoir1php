<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Affichage</title>
</head>
<body>
    <div class = "container">
        <a href="?action=addEtudiant" class="btn btn-primary">Ajouter un Etudiant</a>
        <h1>La Liste des etudiants</h1><br>
        <table class= "table table-stripped">
            <tr>
                <th>ID</th>
                <th>NOm</th>
                <th>Prénom</th>
                <th>Email</th>
                <th>Filière</th>
                <th>Action 1</th>
                <th>Action 2</th>
            </tr>
           <?php foreach($etudiants as $e){ ?>
                <tr>
                    <td><?= $e['id'] ?></td>
                    <td><?= $e['nom'] ?></td>
                    <td><?= $e['prenom'] ?></td>
                    <td><?= $e['email'] ?></td>
                    <td><?= $e['filiere'] ?></td>
                    <td><a href="?action=delete&id=<?php echo $e['id']?>"class="btn btn-danger">Supprimer</a> </td>
                    <td><a href="?action=edit&id=<?= $e['id'] ?>" class= "btn btn-primary">Modifier</a></td>
                </tr>
            <?php } ?>
        </table>
    </div>
</body>
</html>