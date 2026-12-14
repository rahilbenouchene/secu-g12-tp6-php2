
<?php

// Démarrage de la session (cours : slide 125)
session_start();

// Déclaration du tableau associatif $persons
// (cours : slide 64)
if (!isset($_SESSION['persons'])) {

    $_SESSION['persons'] = [
        [
            "nom" => "nom1",
            "prenom" => "prenom1",
            "points" => 5
        ],
        [
            "nom" => "nom2",
            "prenom" => "prenom2",
            "points" => 10
        ],
        [
            "nom" => "nom3",
            "prenom" => "prenom3",
            "points" => 15
        ]
    ];
}

// Récupération des personnes depuis la session
// (cours : slide 76)
$persons = $_SESSION['persons'];

// Initialisation des compteurs
$lignes = 0;
$points = 0;
$numero = 1;

// Calcul du nombre de lignes et du total des points
// (cours : slide 69)
foreach ($persons as $person) {
    $lignes++;
    $points += $person['points'];
}

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Gestion des personnes</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <!-- Grand cadre contenant le tableau, le résumé et les boutons -->
    <div id="container">

        <table id="table1" border="1">

            <thead>
                <tr>
                    <th>N°</th>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Points</th>
                </tr>
            </thead>

            <tbody>

                <?php
                // Parcours du tableau associatif
                // (cours : slide 69)
                foreach ($persons as $person) {
                ?>

                    <tr class="row">

                        <td class="col_number">
                            <?php echo $numero; ?>
                        </td>

                        <td class="col_text">
                            <?php echo $person['nom']; ?>
                        </td>

                        <td class="col_text">
                            <?php echo $person['prenom']; ?>
                        </td>

                        <td class="col_number">
                            <?php echo $person['points']; ?>
                        </td>

                    </tr>

                <?php
                    $numero++;
                }
                ?>

            </tbody>

        </table>

        <!-- Espace résumant le contenu du tableau -->
        <div id="resume">

            <p id="p1">
                <?php echo $lignes; ?> ligne(s)
            </p>

            <p id="p3">
                Total point(s) = <?php echo $points; ?>
            </p>

        </div>

        <!-- Boutons placés à l'intérieur du grand cadre -->
        <div class="buttons">

            <a href="dataJson.php">Console Tableau</a>

            <a href="formDelete.php">Supprimer</a>

            <a href="formAdd.php">Ajouter</a>

        </div>

    </div>

</body>
</html>