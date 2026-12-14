<?php
// Ouverture de la session pour lire les personnes sélectionnées (voir slide X)
session_start();

$persons = $_SESSION["persons"] ?? [];
$selectedIds = $_POST["id"] ?? [];

if (!is_array($selectedIds)) {
    $selectedIds = [$selectedIds];
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Confirmer la suppression</title>
    <!-- Feuille de style (voir slide X) -->
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <h1>Confirmation de suppression</h1>

    <!-- Formulaire transmettant les identifiants (name="id") à deletePerson.php (voir slide X) -->
    <form action="deletePerson.php" method="POST">
        <p>Voulez-vous supprimer la/les ligne(s) sélectionnée(s) ?</p>

        <ul>
            <?php
            // Affichage des éléments sélectionnés avec name="id[]" (voir slide X)
            foreach ($selectedIds as $id) {
                $idx = (int) $id;
                if (isset($persons[$idx])) {
                    $p = $persons[$idx];
                    echo '<li>';
                    echo '<input type="hidden" name="id[]" value="' . $idx . '">';
                    echo htmlspecialchars($p["nom"]) . ' ' . htmlspecialchars($p["prenom"]) . ' (' . htmlspecialchars($p["points"]) . ' pts)';
                    echo '</li>';
                }
            }
            ?>
        </ul>

        <!-- Boutons de confirmation et d'annulation (voir slide X) -->
        <button type="submit">Supprimer</button>
        <a href="index.php">Annuler</a>
    </form>
</body>

</html>