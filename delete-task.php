<?php
require_once "bdd-crud.php";
require_once "connex-handling.php";
deconnex(); //déconnexion de l'utilisateur si nécessaire

// TODO Suppréssion d'une tâche en fonction de son ID passé en $_GET


?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Supprimer une tache</title>
</head>

<body>
    <a href="logout.php">vers la page de deconnexion</a>
    <?php
    if (isset($_POST['del'])) {
        $task_id = (int) $_POST['del'];
        $success = delete_task($task_id);
        if ($success) {
            echo "la tâche a bien été supprimée.";
        } else {
            echo "Échec de la suppression de la tâche.";
        }
    }
    ?>
     <a href="index.php">Retour à la liste des tâches</a>
</body>

</html>