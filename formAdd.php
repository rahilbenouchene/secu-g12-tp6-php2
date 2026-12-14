
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Ajouter une personne</title>
</head>

<body>

    <!-- Création d'un formulaire HTML
         (Cours PHP : slide 82) -->

    <!-- L'attribut action indique le fichier qui reçoit les données.
         La méthode POST permet d'envoyer les données
         (Cours PHP : slide 91) -->

    <form action="addPerson.php" method="POST">

        <!-- Champ de saisie du nom -->
        <label>Nom:</label>
        <input type="text" name="nom">

        <br><br>

        <!-- Champ de saisie du prénom -->
        <label>Prénom:</label>
        <input type="text" name="prenom">

        <br><br>

        <!-- Champ de saisie des points -->
        <label>Points:</label>
        <input type="number" name="points">

        <br><br>

        <!-- Bouton Ajouter -->
        <input type="submit" value="Ajouter"
            style="background-color: #0878C9;
                   color: white;
                   padding: 10px 22px;
                   border: none;
                   cursor: pointer;">

        <!-- Bouton Annuler : retour vers index.php -->
        <a href="index.php"
            style="display: inline-block;
                   background-color: #0878C9;
                   color: white;
                   padding: 10px 22px;
                   text-decoration: none;">

            Annuler

        </a>

    </form>

</body>
</html>