<?php

// Démarrage de la session
// (Cours PHP : slide 125)
session_start();

// Récupération des données envoyées par le formulaire avec POST
// (Cours PHP : slide 91)
$nom = trim($_POST['nom'] ?? '');
$prenom = trim($_POST['prenom'] ?? '');
$points = $_POST['points'] ?? '';

// Validation des données reçues côté serveur
if (
    $nom !== '' &&
    $prenom !== '' &&
    $points !== '' &&
    is_numeric($points) &&
    $points >= 0
) {

    // Ajout d'une nouvelle personne dans le tableau de la session
    // (Cours PHP : slide 125)
    $_SESSION['persons'][] = [
        "nom" => $nom,
        "prenom" => $prenom,
        "points" => $points
    ];

}

// Redirection vers la page principale
header('Location: index.php');
exit;

?>