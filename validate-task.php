<?php
require_once "bdd-crud.php";
require_once "connex-handling.php";
deconnex();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>valider une tâche</title>
</head>
<body>
    <a href="logout.php">vers la page de deconnexion</a>
    <a href="index.php">Retour à la liste des tâches</a>
    <?php 
    
       if (isset($_POST['valid'])) {
        $task_id = (int) $_POST['valid'];
        var_dump($task_id);
        $success = update_task($task_id);
        if ($success) {
            echo "Tâche validée avec succès.";
            $Atask = get_task($task_id);
            var_dump($Atask);
        ?>
        <div>
            <h2>nom de la tache: <?php echo htmlspecialchars($Atask['taskname']); ?></h2>
            <p><?php echo htmlspecialchars($Atask['taskpurpose']); ?></p>
            <p>Créée le: <?php echo htmlspecialchars($Atask['created_at']); // convertir à la bonne tz
                            ?></p>
            <p> Statut: <?php echo htmlspecialchars($Atask['status']); ?></p>
            <form action="delete-task.php" method="post">
                <input type="hidden" name="del" value="<?php echo $Atask['id']; ?>">
                <input type="submit" value="Supprimer la tâche">
            </form>
        </div>
    <?php } else {echo "Échec de la validation de la tâche.";}}?>
    
</body>
</html>