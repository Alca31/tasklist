<?php
require_once "bdd-crud.php";


function register()
{

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $username = htmlentities(trim($_POST['username']));
        $email = htmlentities(trim($_POST['email']));
        $confirm_email = htmlentities(trim($_POST['confirm_email']));
        $password = htmlentities(trim($_POST['password']));
        $confirm_password = htmlentities(trim($_POST['confirm_password']));

        if (
            empty($username) or empty($email) or empty($password) or
            empty($confirm_password) or empty($confirm_email)
        ) {
            if (empty($username)) {
                echo "le nom d'utilisateur est vide <br>";
            }
            if (empty($email)) {
                echo "l'email est vide <br>";
            }
            if (empty($confirm_email)) {
                echo "il faut confirmé l'émail<br>";
            }
            if (empty($password)) {
                echo "le mdp est vide <br>";
            }
            if (empty($confirm_password)) {
                echo "il faut confirmer le mdp <br>";
            }
            return;
        }

        if ($email !== $confirm_email) {
            echo "Les adresses e-mail ne correspondent pas.";
            return;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            echo "Adresse e-mail invalide.";
            return;
        }

        if ($password !== $confirm_password) {
            echo "Les mots de passe ne correspondent pas.";
            return;
        }
        /*
        $success=get_user($username, $email);//toujours des problème de typage
        if ($success != null) { // test si l'user existe
            echo "Ce nom d'utilisateur ou cette adresse e-mail est déjà utilisé.";
            return;
        }
        */

        create_user($username, $email, $password);
        echo "Inscription réussie. Vous pouvez maintenant vous connecter.";

    }
}


?>


<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription</title>
</head>

<body>
      <h1>Inscription</h1>
    <form action="inscription.php" method="post">
        <label for="username">Nom d'utilisateur:</label>
        <input type="text" id="username" name="username" required>
        <br>
        <label for="email">mail:</label>
        <input type="email" id="email" name="email" required>
        <br>
        <label for="confirm_email">confimez l'email:</label>
        <input type="email" id="confirm_email" name="confirm_email" required>
        <br>
        <label for="password">Mot de passe:</label>
        <input type="password" id="password" name="password" required>
        <br>
        <label for="confirm_password">Confirmer le mot de passe:</label>
        <input type="password" id="confirm_password" name="confirm_password" required>
        <br>
        <button type="submit">S'inscrire</button>
    </form>
    <p>Déjà inscrit ? <a href="login.php">Connectez-vous</a></p>
    <?php 
         register();
    ?>

</body>

</html>