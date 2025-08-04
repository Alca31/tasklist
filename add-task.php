<?php
require_once "bdd-crud.php";
require_once "connex-handling.php";
deconnex();

if ($_SERVER["REQUEST_METHOD"] == "POST" and isset($_POST["name"]) && isset($_POST["purpose"])) {

    $taskname = htmlentities(trim($_POST["name"]));
    $taskpurpose = htmlentities(trim($_POST["purpose"]));
    $id_userSession = $_SESSION['id'];
    if (empty($taskname) || empty($taskpurpose)) {
        $notif = "Veuillez remplir tous les champs.";
    }
    try {
        $success = add_task($taskname, $taskpurpose, $id_userSession);
        if ($success) {
            $notif = "votre tâche s'est bien crée";
            $addedTask = get_task($success);
        } else {
            $notif = "votre tâche n'a pas pû être crée à cause d'une erreur";
        }
    } catch (PDOException $e) {
        echo "Erreur de connexion: " . $e->getMessage();
    }
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>créer une tâche</title>
</head>

<body>
    <a href="?deconnexion">deconnexion</a>
    <h1>vous pouvez créer une tâche ici:</h1>
    <form action="add-task.php" method="post">
        <label for="name">nom de votre tache</label>
        <input type="text" id="name" name="name" required>
        <label for="purpose">Objet de votre tâche</label>
        <textarea name="purpose" id="purpose" required>
           faire la vaisselle...
        </textarea>
        <input type="submit" value="Valider">
    </form>
    <p><?php if (isset($notif)) { echo $notif; }; ?></p>
    <?php if (isset($addedTask)): ?>
        <div>
            <h2>nom de la tache: <?php echo htmlspecialchars($addedTask['taskname']); ?></h2>
            <p><?php echo htmlspecialchars($addedTask['taskpurpose']); ?></p>
            <p>Créée le: <?php echo htmlspecialchars($addedTask['created_at']); // convertir à la bonne tz
                            ?></p>
            <p> Statut: <?php echo htmlspecialchars($addedTask['status']); ?></p>
            <form action="validate-task.php" method="post">
                <input type="hidden" name="task_id" value="<?php $addedTask['id']; ?>">
                <input type="submit" value="Valider la tâche">
            </form>
            <form action="show-task.php" method="post">
                <input type="hidden" name="task_id" value="<?php $addedTask['id']; ?>">
                <input type="submit" value="voir la tâche en détail">
            </form>
            <form action="delete-task.php" method="post">
                <input type="hidden" name="task_id" value="<?php $addedTask['id']; ?>">
                <input type="submit" value="Supprimer la tâche">
            </form>
        </div>
         <?php endif?>
     <a href="index.php">Retour à la liste des tâches</a>
</body>

</html>