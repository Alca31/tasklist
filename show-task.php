<?php
require_once "bdd-crud.php";
require_once "connex-handling.php";
deconnex(); //déconnexion de l'utilisateur si nécessaire


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>voir une tâche</title>
</head>
<body>
    <a href="logout.php">vers la page de deconnexion</a>
    <?php if (isset($_POST['show'])) {
        $task_id = $_POST['show'];
        $Atask = get_task($task_id); ?>
        <div>
            <h2>nom de la tache: <?php echo htmlspecialchars($Atask['taskname']); ?></h2>
            <p><?php echo htmlspecialchars($Atask['taskpurpose']); ?></p>
            <p>Créée le: <?php echo htmlspecialchars($Atask['created_at']); // convertir à la bonne tz
                            ?></p>
            <p> Statut: <?php echo htmlspecialchars($Atask['status']); ?></p>
            <form action="validate-task.php" method="post">
                <input type="hidden" name="valid" value="<?php echo $Atask['id']; ?>">
                <input type="submit" value="Valider la tâche">
            </form>
            <form action="delete-task.php" method="post">
                <input type="hidden" name="del" value="<?php echo $Atask['id']; ?>">
                <input type="submit" value="Supprimer la tâche">
            </form>
        </div>
       <?php }?>
    <a href="index.php">Retour à la liste des tâches</a>
</body>
</html>