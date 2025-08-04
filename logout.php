<?php
require_once 'connex-handling.php';
deconnex();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Deconnexion</title>
</head>
<body>
                    <form action="logout.php" method="post">
                    <input type="hidden" name="deconnexion" value="deconnexion">
                    <input type="submit" value="deconnectez vous">
                    </form>
                    <a href="index.php">retournez voir vos tâches</a>
</body>
</html>