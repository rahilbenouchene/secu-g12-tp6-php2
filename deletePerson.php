<?php
// Ouverture de la session pour supprimer les éléments choisis (voir slide X)
session_start();

// Traitement de la suppression à partir de $_POST['id'] (voir slide X)
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_SESSION["persons"])) {
    $ids = $_POST["id"] ?? [];

    if (!is_array($ids)) {
        $ids = [$ids];
    }

    foreach ($ids as $id) {
        $idx = (int) $id;
        if (isset($_SESSION["persons"][$idx])) {
            unset($_SESSION["persons"][$idx]);
        }
    }

    // Réindexation du tableau pour garder une numérotation cohérente (voir slide X)
    $_SESSION["persons"] = array_values($_SESSION["persons"]);
}

// Redirection vers index.php (voir slide X)
header("Location: index.php");
exit;