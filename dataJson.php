
<?php

// Démarrage de la session
// (Cours PHP : slide 125)
session_start();

// Récupération du tableau des personnes
$persons = $_SESSION['persons'] ?? [];

// Initialisation des variables
$lignes = 0;
$points = 0;

// Calcul du nombre de lignes et du total des points
// (Cours PHP : slide 69)
foreach ($persons as $person) {
    $lignes++;
    $points += $person['points'];
}

// Encodage des trois variables au format JSON
// (Cours PHP : slides 131 et 132)
$json = json_encode([
    "persons" => $persons,
    "lignes" => $lignes,
    "points" => $points
], JSON_PRETTY_PRINT);

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Console Tableau</title>
</head>

<body>

    <!-- Affichage du résultat JSON -->
    <pre><?php echo htmlspecialchars($json); ?></pre>

    <!-- Bouton Retour vers la page principale -->
    <a href="index.php"
       style="display: inline-block;
              background-color: #0878C9;
              color: white;
              padding: 10px 22px;
              text-decoration: none;">

        Retour

    </a>

</body>
</html>