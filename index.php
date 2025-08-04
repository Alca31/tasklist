<?php
require_once "bdd-crud.php";
require_once "connex-handling.php";
deconnex(); //déconnexion de l'utilisateur si nécessaire
$user_id = $_SESSION['id'];
$Alltasks = get_all_task($user_id)


?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Voir les taches</title>
</head>

<body>
        <a href="logout.php">vers la page de deconnexion</a>
        <a href="add-task.php">créez une tâche</a>
    <h1>Liste des tâches :</h1>
    <div>
        <?php if (isset($Alltasks)) { foreach ($Alltasks as $taskrow): ?>
            <div>
                <h2>nom de la tache: <?php echo htmlspecialchars($taskrow['taskname']); ?></h2>
                <p><?php echo htmlspecialchars($taskrow['taskpurpose']); ?></p>
                <p>Créée le: <?php echo htmlspecialchars($taskrow['created_at']); // convertir à la bonne tz
                                ?></p>
                <p> Statut: <?php echo htmlspecialchars($taskrow['status']); ?></p>
                <form action="validate-task.php" method="post">
                    <input type="hidden" name="valid" value="<?php echo $taskrow['id']; ?>">
                    <input type="submit" value="Valider la tâche">
                </form>
                <form action="show-task.php" method="post">
                    <input type="hidden" name="show" value="<?php echo $taskrow['id']; ?>">
                    <input type="submit" value="voir la tâche en détail">
                </form>
                <form action="delete-task.php" method="post">
                    <input type="hidden" name="del" value="<?php echo $taskrow['id']; ?>">
                    <input type="submit" value="Supprimer la tâche">
                </form>
            </div>
        <?php endforeach; }?>

    </div>
</body>

</html>